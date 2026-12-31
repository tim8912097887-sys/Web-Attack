export interface ApiSuccessResponse<T = unknown> {
  status: "ok";
  data: T;
}

export interface ApiFailResponse {
  status: "fail";
  message: string;
}

export type ApiResponse<T = unknown> = ApiSuccessResponse<T> | ApiFailResponse;
