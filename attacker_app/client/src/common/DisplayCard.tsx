import type { KeyboardEvent, ReactNode } from "react";

export interface DisplayCardProps {
  name: string;
  subtitle?: string;
  badge?: string;
  action?: ReactNode;
  onClick?: (name: string) => void;
  className?: string;
}

const AVATAR_TONES = [
  "bg-blue-50 text-blue-700 ring-blue-600/15",
  "bg-emerald-50 text-emerald-700 ring-emerald-600/15",
  "bg-violet-50 text-violet-700 ring-violet-600/15",
  "bg-amber-50 text-amber-700 ring-amber-600/15",
  "bg-rose-50 text-rose-700 ring-rose-600/15",
  "bg-cyan-50 text-cyan-700 ring-cyan-600/15",
] as const;

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean);
  if (parts.length === 0) return "?";
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return `${parts[0][0]}${parts[parts.length - 1][0]}`.toUpperCase();
}

function getAvatarTone(name: string): string {
  let hash = 0;
  for (let i = 0; i < name.length; i += 1) {
    hash = name.charCodeAt(i) + ((hash << 5) - hash);
  }
  return AVATAR_TONES[Math.abs(hash) % AVATAR_TONES.length];
}

export function DisplayCard({
  name,
  subtitle,
  badge,
  action,
  onClick,
  className = "",
}: DisplayCardProps) {
  const isInteractive = typeof onClick === "function";

  const handleKeyDown = (e: KeyboardEvent<HTMLElement>) => {
    if (!isInteractive) return;
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      onClick(name);
    }
  };

  return (
    <article
      onClick={isInteractive ? () => onClick(name) : undefined}
      onKeyDown={isInteractive ? handleKeyDown : undefined}
      role={isInteractive ? "button" : undefined}
      tabIndex={isInteractive ? 0 : undefined}
      className={[
        "group flex items-center justify-between gap-4 rounded-xl border border-slate-200/90 bg-white p-4 shadow-xs transition-all duration-150",
        isInteractive
          ? "cursor-pointer hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
          : "hover:border-slate-300 hover:shadow-sm",
        className,
      ]
        .filter(Boolean)
        .join(" ")}
    >
      <div className="flex min-w-0 items-center gap-3.5">
        <div
          aria-hidden="true"
          className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold ring-1 ring-inset ${getAvatarTone(name)}`}
        >
          {getInitials(name)}
        </div>

        <div className="min-w-0">
          <div className="flex items-center gap-2">
            <h3 className="truncate text-sm font-semibold text-slate-900">
              {name}
            </h3>
            {badge && (
              <span className="inline-flex shrink-0 items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
                {badge}
              </span>
            )}
          </div>
          {subtitle && (
            <p className="mt-0.5 truncate text-xs text-slate-500">{subtitle}</p>
          )}
        </div>
      </div>

      {action && <div className="shrink-0">{action}</div>}
    </article>
  );
}
