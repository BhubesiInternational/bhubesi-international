import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Loader2, Send } from "lucide-react";
import { toast } from "sonner";
import { submitForVerification } from "@/lib/server-fns";

export function missingItems(stats) {
  if (!stats) return ["Loading your file"];
  const missing = [];
  if (!stats.onboardingSubmitted) missing.push("Submit the onboarding form");
  if (!stats.ndaSigned) missing.push("Sign the mutual NDA");
  if (!stats.ncSigned) missing.push("Sign the non-circumvention agreement");
  if (!stats.documentsTotal) missing.push("Upload at least one document");
  return missing;
}

export default function SubmitPackButton({ context, className }) {
  const queryClient = useQueryClient();
  const missing = missingItems(context.stats);
  const ready = missing.length === 0;
  const already = context.client.stage !== "onboarding";

  const mutation = useMutation({
    mutationFn: () => submitForVerification({ data: { clientId: context.client.id } }),
    onSuccess: async () => {
      toast.success("Pack submitted for verification");
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
    },
    onError: (error) => toast.error(error?.message || "Could not submit the pack"),
  });

  if (already) {
    return (
      <p className="rounded-md border border-[#E2E8F0] bg-[#F4F7FA] px-3 py-2.5 text-xs text-[#475569]">
        Pack submitted to Tshusumetso and now in the verification stage.
      </p>
    );
  }

  return (
    <div className={className}>
      <button
        type="button"
        onClick={() => mutation.mutate()}
        disabled={!ready || mutation.isPending}
        className="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-[#127369] px-4 text-sm font-medium text-white transition-colors hover:bg-[#0f6157] disabled:cursor-not-allowed disabled:bg-slate-300"
      >
        {mutation.isPending ? <Loader2 className="h-4 w-4 animate-spin" /> : <Send className="h-4 w-4" />}
        Submit pack for verification
      </button>
      {!ready && (
        <ul className="mt-2 space-y-1">
          {missing.map((item) => (
            <li key={item} className="text-xs text-[#64748B]">
              · {item}
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}