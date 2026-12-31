import { DisplayCard } from "../common/DisplayCard";

export interface SessionListProps {
  sessions: string[];
  isLoading?: boolean;
  error?: string | null;
  onRetry?: () => void;
  onSelectName?: (name: string) => void;
  emptyMessage?: string;
}

function SessionListSkeleton() {
  return (
    <div
      aria-busy="true"
      aria-label="Loading user sessions"
      className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
    >
      {Array.from({ length: 6 }).map((_, index) => (
        <div
          key={index}
          className="flex items-center gap-3.5 rounded-xl border border-slate-200 bg-white p-4 shadow-xs"
        >
          <div className="h-10 w-10 shrink-0 animate-pulse rounded-full bg-slate-200" />
          <div className="flex-1 space-y-2">
            <div className="h-4 w-2/3 animate-pulse rounded bg-slate-200" />
            <div className="h-3 w-1/3 animate-pulse rounded bg-slate-100" />
          </div>
        </div>
      ))}
    </div>
  );
}

export function SessionList({
  sessions,
  isLoading = false,
  error = null,
  onRetry,
  onSelectName,
  emptyMessage = "No user sessions available.",
}: SessionListProps) {
  if (isLoading && sessions.length === 0) {
    return <SessionListSkeleton />;
  }

  if (error) {
    return (
      <div
        role="alert"
        className="flex flex-col items-start justify-between gap-4 rounded-xl border border-red-200 bg-red-50/80 p-5 sm:flex-row sm:items-center"
      >
        <div>
          <h2 className="text-sm font-semibold text-red-900">
            Failed to load user sessions
          </h2>
          <p className="mt-1 text-sm text-red-700">{error}</p>
        </div>

        {onRetry && (
          <button
            type="button"
            onClick={onRetry}
            className="shrink-0 rounded-lg bg-red-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
          >
            Try again
          </button>
        )}
      </div>
    );
  }

  if (sessions.length === 0) {
    return (
      <div className="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
        <p className="text-sm font-medium text-slate-600">{emptyMessage}</p>
      </div>
    );
  }

  return (
    <ul
      className={[
        "grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 transition-opacity duration-150",
        isLoading ? "opacity-60" : "opacity-100",
      ].join(" ")}
    >
      {sessions.map((session, index) => (
        <li key={`${session}-${index}`}>
          <DisplayCard
            name={session}
            subtitle="Active member"
            onClick={onSelectName}
          />
        </li>
      ))}
    </ul>
  );
}
