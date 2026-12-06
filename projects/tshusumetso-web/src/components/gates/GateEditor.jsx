import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Loader2 } from "lucide-react";
import { toast } from "sonner";
import StatusPill from "@/components/portal/StatusPill";
import { GATE_LABELS } from "@/components/portal/GateTrack";
import { updateGate } from "@/lib/server-fns";
import { formatDate } from "@/lib/format";

const OPTIONS = [
  { value: "pending", label: "Not started", tone: "neutral" },
  { value: "active", label: "In progress", tone: "warning" },
  { value: "complete", label: "Complete", tone: "success" },
];

function GateRow({ clientId, index, gate, editable }) {
  const queryClient = useQueryClient();
  const [status, setStatus] = useState(gate?.status || "pending");
  const [notes, setNotes] = useState(gate?.notes || "");

  const mutation = useMutation({
    mutationFn: () => updateGate({ data: { clientId, gate: index, status, notes } }),
    onSuccess: async () => {
      toast.success(`Gate ${index} updated`);
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
      await queryClient.invalidateQueries({ queryKey: ["client-file"] });
      await queryClient.invalidateQueries({ queryKey: ["staff-overview"] });
    },
    onError: (error) => toast.error(error?.message || "Could not update the gate"),
  });

  const tone = OPTIONS.find((o) => o.value === status)?.tone ?? "neutral";

  return (
    <div className="rounded-md border border-[#E2E8F0] bg-white p-3.5">
      <div className="flex flex-wrap items-center justify-between gap-2">
        <div className="flex min-w-0 items-center gap-2.5">
          <span className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1A3B63] text-[11px] font-semibold text-white">
            {index}
          </span>
          <div className="min-w-0">
            <p className="truncate text-sm font-medium">{GATE_LABELS[index]}</p>
            {gate?.updated_date && (
              <p className="font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
                Updated {formatDate(gate.updated_date)}
              </p>
            )}
          </div>
        </div>
        <StatusPill tone={tone}>
          {OPTIONS.find((o) => o.value === status)?.label}
        </StatusPill>
      </div>

      {editable ? (
        <div className="mt-3 grid gap-2 sm:grid-cols-[160px_1fr_auto]">
          <select
            value={status}
            onChange={(event) => setStatus(event.target.value)}
            className="min-h-[40px] rounded-md border border-[#CBD5E1] bg-white px-2.5 text-[16px] outline-none focus:border-[#127369] sm:text-sm"
          >
            {OPTIONS.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
          <input
            value={notes}
            onChange={(event) => setNotes(event.target.value)}
            placeholder="Notes for this gate"
            className="min-h-[40px] rounded-md border border-[#CBD5E1] bg-white px-3 text-[16px] outline-none placeholder:text-[#94A3B8] focus:border-[#127369] sm:text-sm"
          />
          <button
            type="button"
            onClick={() => mutation.mutate()}
            disabled={mutation.isPending}
            className="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-md bg-primary px-3 text-sm font-medium text-white transition-colors hover:bg-primary/90 disabled:opacity-50"
          >
            {mutation.isPending && <Loader2 className="h-3.5 w-3.5 animate-spin" />} Save
          </button>
        </div>
      ) : (
        gate?.notes && <p className="mt-2 text-xs text-[#64748B]">{gate.notes}</p>
      )}
    </div>
  );
}

export default function GateEditor({ clientId, gates, editable = true }) {
  const byIndex = new Map((gates || []).map((g) => [g.gate, g]));
  return (
    <div className="space-y-2">
      {GATE_LABELS.map((_label, index) => (
        <GateRow
          key={index}
          clientId={clientId}
          index={index}
          gate={byIndex.get(index)}
          editable={editable}
        />
      ))}
    </div>
  );
}