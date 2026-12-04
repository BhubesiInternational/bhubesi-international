import { cn } from "@/lib/utils";

export default function Stat({ value, label, note, tone, className }) {
  return (
    <div className={cn("rounded-md border border-[#E2E8F0] bg-[#F4F7FA] px-3 py-2.5", className)}>
      <p
        className={cn(
          "font-display text-2xl leading-none",
          tone === "warning" && "text-[#D97706]",
          tone === "success" && "text-[#127369]",
          tone === "danger" && "text-red-600",
          !tone && "text-primary",
        )}
      >
        {value}
      </p>
      <p className="mt-1.5 text-xs leading-tight text-[#64748B]">{label}</p>
      {note && <p className="mt-1 text-xs leading-tight text-[#94A3B8]">{note}</p>}
    </div>
  );
}