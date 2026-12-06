import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Loader2 } from "lucide-react";
import { toast } from "sonner";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { SelectInput, TextInput } from "@/components/portal/Field";
import { recordDecision } from "@/lib/staff-fns";

const DECISIONS = [
  { value: "in_review", label: "Move to in review" },
  { value: "referred", label: "Refer back to the analyst" },
  { value: "approved", label: "Approved" },
  { value: "declined", label: "Declined" },
];

export default function DecisionDialog({ submission, open, onOpenChange }) {
  const queryClient = useQueryClient();
  const [decision, setDecision] = useState("in_review");
  const [notes, setNotes] = useState(submission?.decision_notes || "");

  const mutation = useMutation({
    mutationFn: () => recordDecision({ data: { submissionId: submission.id, decision, notes } }),
    onSuccess: async () => {
      toast.success("Committee decision recorded");
      await queryClient.invalidateQueries({ queryKey: ["staff-overview"] });
      await queryClient.invalidateQueries({ queryKey: ["client-file"] });
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
      onOpenChange(false);
    },
    onError: (error) => toast.error(error?.message || "Could not record the decision"),
  });

  if (!submission) return null;

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent className="sm:max-w-md">
        <DialogHeader>
          <DialogTitle className="font-display tracking-wide">{submission.reference}</DialogTitle>
          <DialogDescription>
            Record the credit committee outcome for {submission.company_name || "this client"}.
          </DialogDescription>
        </DialogHeader>
        <div className="space-y-3">
          <SelectInput
            label="Decision"
            value={decision}
            onChange={(event) => setDecision(event.target.value)}
            options={DECISIONS}
          />
          <TextInput
            label="Committee notes"
            value={notes}
            onChange={(event) => setNotes(event.target.value)}
            textarea
            rows={4}
            placeholder="Conditions, reasons or the next step"
          />
          <button
            type="button"
            onClick={() => mutation.mutate()}
            disabled={mutation.isPending}
            className="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary/90 disabled:opacity-50"
          >
            {mutation.isPending && <Loader2 className="h-4 w-4 animate-spin" />} Record decision
          </button>
        </div>
      </DialogContent>
    </Dialog>
  );
}