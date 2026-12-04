import { cn } from "@/lib/utils";

export const GATE_LABELS = [
  "Origination",
  "Screening",
  "Pre-feasibility",
  "Feasibility",
  "Structuring",
  "Due diligence",
  "Credit committee",
  "Financial close",
];

const DOT = {
  complete: "bg-[#127369]",
  active: "bg-[#D97706]",
  pending: "bg-slate-300",
};

export function gateLabel(index) {
  return `Gate ${index}`;
}

export default function GateTrack({ gates = [], compact = false, className }) {
  const byIndex = new Map(gates.map((g) => [g.gate, g]));

  if (compact) {
    return (
      <div className={cn("flex items-center gap-1.5", className)} aria-label="Gate status">
        <span className="label-mono hidden shrink-0 text-[10px] sm:inline">Gates</span>
        {Array.from({ length: 8 }, (_, i) => {
          const status = byIndex.get(i)?.status ?? "pending";
          return (
            <span key={i} className="group relative flex items-center">
              <span
                className={cn("h-2 w-2 rounded-full", DOT[status])}
                title={`Gate ${i} — ${GATE_LABELS[i]} (${status})`}
              />
              {status === "active" && (
                <span className="absolute inset-0 animate-ping rounded-full bg-[#D97706]/60" />
              )}
            </span>
          );
        })}
      </div>
    );
  }

  return (
    <ol className={cn("relative flex w-full items-start justify-between gap-1", className)}>
      <div className="absolute left-0 right-0 top-[13px] h-px bg-slate-200" aria-hidden="true" />
      {Array.from({ length: 8 }, (_, i) => {
        const status = byIndex.get(i)?.status ?? "pending";
        return (
          <li key={i} className="relative flex min-w-0 flex-1 flex-col items-center gap-2 text-center">
            <span className="relative flex h-7 w-7 items-center justify-center">
              {status === "active" && (
                <span className="absolute h-6 w-6 animate-ping rounded-full bg-[#D97706]/30" />
              )}
              <span
                className={cn(
                  "relative flex h-[26px] w-[26px] items-center justify-center rounded-full text-[10px] font-semibold ring-4 ring-white",
                  DOT[status],
                  status === "pending" ? "text-slate-600" : "text-white",
                )}
              >
                {i}
              </span>
            </span>
            <span
              className={cn(
                "hidden text-xs leading-tight sm:block",
                status === "pending" ? "text-[#64748B]" : "text-foreground",
                status === "active" && "font-semibold",
              )}
            >
              {GATE_LABELS[i]}
            </span>
          </li>
        );
      })}
    </ol>
  );
}