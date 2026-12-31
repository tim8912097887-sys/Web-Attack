import axios, {
  type AxiosError,
  type AxiosResponse,
  type InternalAxiosRequestConfig,
} from "axios";
import type { ApiFailResponse } from "../../types/api";

// Extend AxiosRequestConfig to support per-request retry overrides & tracking
declare module "axios" {
  export interface AxiosRequestConfig {
    retry?: number;
    retryDelay?: number;
    _retryCount?: number;
  }
}

export class ApiError extends Error {
  public readonly statusCode?: number;
  public readonly serverStatus?: "fail";
  public readonly originalError?: unknown;

  constructor(
    message: string,
    options?: {
      statusCode?: number;
      serverStatus?: "fail";
      originalError?: unknown;
    },
  ) {
    super(message);
    this.name = "ApiError";
    this.statusCode = options?.statusCode;
    this.serverStatus = options?.serverStatus;
    this.originalError = options?.originalError;
  }
}

function isApiFailResponse(data: unknown): data is ApiFailResponse {
  return (
    typeof data === "object" &&
    data !== null &&
    "status" in data &&
    (data as ApiFailResponse).status === "fail" &&
    "message" in data &&
    typeof (data as ApiFailResponse).message === "string"
  );
}

const DEFAULT_RETRIES = 3;
const DEFAULT_RETRY_DELAY_MS = 1000;
const IDEMPOTENT_METHODS = new Set(["get", "head", "options", "put", "delete"]);

function shouldRetry(error: AxiosError): boolean {
  if (axios.isCancel(error) || !error.config) {
    return false;
  }

  const maxRetries = error.config.retry ?? DEFAULT_RETRIES;
  const currentRetry = error.config._retryCount ?? 0;
  if (currentRetry >= maxRetries) {
    return false;
  }

  const method = (error.config.method ?? "get").toLowerCase();
  if (!IDEMPOTENT_METHODS.has(method)) {
    return false;
  }

  // Retry on network/timeout errors (no response), 429 Too Many Requests, or 5xx server errors
  if (!error.response) {
    return true;
  }

  const { status } = error.response;
  return status === 429 || status >= 500;
}

const sleep = (ms: number) => new Promise((resolve) => setTimeout(resolve, ms));

export const sessionIdClient = axios.create({
  baseURL: "http://localhost:3000/api/sessions",
  timeout: 10_000,
  headers: {
    "Content-Type": "application/json",
  },
});

sessionIdClient.interceptors.response.use(
  // Handle HTTP 2xx responses that still return { status: "fail", message: "..." }
  (response: AxiosResponse) => {
    if (isApiFailResponse(response.data)) {
      return Promise.reject(
        new ApiError(response.data.message, {
          statusCode: response.status,
          serverStatus: "fail",
        }),
      );
    }

    return response;
  },

  // Handle retries and HTTP error responses (4xx / 5xx / network errors)
  async (error: AxiosError) => {
    if (shouldRetry(error) && error.config) {
      const config = error.config as InternalAxiosRequestConfig;
      config._retryCount = (config._retryCount ?? 0) + 1;

      const baseDelay = config.retryDelay ?? DEFAULT_RETRY_DELAY_MS;
      const exponentialDelay = baseDelay * 2 ** (config._retryCount - 1);

      await sleep(exponentialDelay);
      return sessionIdClient(config);
    }

    // Extract server { status: "fail", message: string } error if present
    const responseData = error.response?.data;
    if (isApiFailResponse(responseData)) {
      return Promise.reject(
        new ApiError(responseData.message, {
          statusCode: error.response?.status,
          serverStatus: "fail",
          originalError: error,
        }),
      );
    }

    // Fallback for network/timeout/unexpected errors
    const fallbackMessage =
      error.code === "ECONNABORTED"
        ? "Request timed out. Please try again."
        : error.message || "An unexpected network error occurred.";

    return Promise.reject(
      new ApiError(fallbackMessage, {
        statusCode: error.response?.status,
        originalError: error,
      }),
    );
  },
);
