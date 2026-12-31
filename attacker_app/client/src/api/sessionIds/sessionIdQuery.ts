import type { ApiSuccessResponse } from "../../types/api";
import { sessionIdClient } from "./sessionIdClient";

export async function fetchSessions(signal?: AbortSignal): Promise<string[]> {
  const response = await sessionIdClient.get<ApiSuccessResponse<string[]>>("", {
    signal,
  });

  return response.data.data;
}
