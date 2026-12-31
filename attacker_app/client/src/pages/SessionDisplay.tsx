import { useCallback, useEffect, useState } from "react";
import { fetchSessions } from "../api/sessionIds/sessionIdQuery";
import { ApiError } from "../api/sessionIds/sessionIdClient";
import { SessionList } from "../components/SessionList";

export function SessionDisplayPage() {
  const [sessions, setSessions] = useState<string[]>([]);
  const [isLoading, setIsLoading] = useState<boolean>(true);
  const [error, setError] = useState<string | null>(null);
  const [refreshTick, setRefreshTick] = useState(0);

  const handleRefresh = useCallback(() => {
    setRefreshTick((prev) => prev + 1);
  }, []);

  useEffect(() => {
    const controller = new AbortController();

    async function loadSessions() {
      setIsLoading(true);
      setError(null);

      try {
        const data = await fetchSessions(controller.signal);
        setSessions(data);
      } catch (err) {
        // Ignore aborted requests (e.g., unmount or rapid refresh)
        if (controller.signal.aborted) return;

        if (err instanceof ApiError) {
          setError(err.message);
        } else {
          setError("An unexpected error occurred.");
        }
      } finally {
        if (!controller.signal.aborted) {
          setIsLoading(false);
        }
      }
    }

    void loadSessions();

    return () => {
      controller.abort();
    };
  }, [refreshTick]);

  return (
    <main className="min-h-screen bg-slate-50">
      <div className="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <header className="mb-8 flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <div className="flex items-center gap-2.5">
              <h1 className="text-2xl font-bold tracking-tight text-slate-900">
                Sessions
              </h1>
              {!isLoading && !error && (
                <span className="rounded-full bg-slate-200/70 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                  {sessions.length}
                </span>
              )}
            </div>
            <p className="mt-1 text-sm text-slate-600">
              Directory of all active sessions.
            </p>
          </div>

          <button
            type="button"
            onClick={handleRefresh}
            disabled={isLoading}
            className="inline-flex items-center gap-2 self-start rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60 sm:self-auto"
          >
            <svg
              aria-hidden="true"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth={2}
              className={`h-4 w-4 ${isLoading ? "animate-spin" : ""}`}
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
              />
            </svg>
            {isLoading ? "Refreshing..." : "Refresh"}
          </button>
        </header>

        <section aria-label="Session list">
          <SessionList
            sessions={sessions}
            isLoading={isLoading}
            error={error}
            onRetry={handleRefresh}
          />
        </section>
      </div>
    </main>
  );
}
