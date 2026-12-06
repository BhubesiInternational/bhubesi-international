import { ShieldAlert } from "lucide-react";
import { cn } from "@/lib/utils";

export default function PurgeNotice({ className, compact = false }) {
  return (
    <div
      className={cn(
        "flex items-start gap-2.5 rounded-md border border-[#D97706]/30 bg-gradient-to-r from-red-50 via-orange-50 to-amber-50 px-3 py-2.5",
        className,
      )}
    >
      <ShieldAlert className="mt-0.5 h-4 w-4 shrink-0 text-[#B45309]" aria-hidden="true" />
      <div className="min-w-0">
        <p className="text-xs font-semibold text-[#9a5403]">Ephemeral purge on submission</p>
        {!compact && (
          <p className="mt-0.5 text-xs leading-relaxed text-[#7c4a06]">
            Documents are purged immediately upon Credit Committee hand-off. Nothing you upload stays on the
            server after the pack is released.
          </p>
        )}
      </div>
    </div>
  );
}