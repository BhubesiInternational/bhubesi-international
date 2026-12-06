import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { CheckCircle2, Loader2, PenLine } from "lucide-react";
import { toast } from "sonner";
import Panel from "@/components/portal/Panel";
import StatusPill from "@/components/portal/StatusPill";
import { TextInput } from "@/components/portal/Field";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { signAgreement } from "@/lib/server-fns";
import { formatDate } from "@/lib/format";

const TERMS = {
  mutual_nda: {
    title: "Mutual non-disclosure agreement",
    term: "36-month term",
    body: "Each party keeps the other's information confidential, uses it only to evaluate the proposed engagement, and does not disclose it to third parties. Confidentiality obligations survive termination for 5 years.",
  },
  non_circumvention: {
    title: "Non-circumvention agreement",
    term: "24-month non-circumvention",
    body: "Neither party will circumvent the other by dealing directly with introduced parties, including access to the Kings Forum. Tshusumetso Financial Solutions is the entry point to the Kings Forum for the duration of this agreement.",
  },
};

function SignDialog({ agreementType, context, open, onOpenChange }) {
  const queryClient = useQueryClient();
  const client = context.client;
  const [name, setName] = useState(client.signatory_name || "");
  const [capacity, setCapacity] = useState(client.signatory_capacity || "");
  const [signature, setSignature] = useState("");

  const mutation = useMutation({
    mutationFn: () =>
      signAgreement({
        data: {
          clientId: client.id,
          agreementType,
          signatoryName: name,
          signatoryCapacity: capacity,
          signature,
        },
      }),
    onSuccess: async () => {
      toast.success("Agreement signed");
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
      onOpenChange(false);
      setSignature("");
    },
    onError: (error) => toast.error(error?.message || "Could not sign the agreement"),
  });

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent className="sm:max-w-lg">
        <DialogHeader>
          <DialogTitle className="font-display tracking-wide">
            {TERMS[agreementType].title}
          </DialogTitle>
          <DialogDescription>
            Signing here is a binding electronic signature under the Electronic Communications and
            Transactions Act.
          </DialogDescription>
        </DialogHeader>
        <div className="space-y-4">
          <TextInput
            label="Full name"
            value={name}
            onChange={(e) => setName(e.target.value)}
            placeholder="Annami Bruwer"
          />
          <TextInput
            label="Capacity"
            value={capacity}
            onChange={(e) => setCapacity(e.target.value)}
            placeholder="Director"
          />
          <TextInput
            label="Type your full name to sign"
            value={signature}
            onChange={(e) => setSignature(e.target.value)}
            placeholder="Type your name exactly"
            hint="Your typed name is recorded with the date and time of signature."
          />
          <button
            type="button"
            onClick={() => mutation.mutate()}
            disabled={mutation.isPending || signature.trim().length < 2}
            className="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-[#127369] px-4 text-sm font-medium text-white transition-colors hover:bg-[#0f6157] disabled:opacity-50"
          >
            {mutation.isPending && <Loader2 className="h-4 w-4 animate-spin" />}
            Sign agreement
          </button>
        </div>
      </DialogContent>
    </Dialog>
  );
}

export default function AgreementPanel({ context }) {
  const [signing, setSigning] = useState(null);
  const locked = context.client.stage !== "onboarding";

  const agreementFor = (type) => context.agreements.find((a) => a.agreement_type === type);

  return (
    <Panel label="Engagement" title="Mutual NDA & non-circumvention">
      <div className="grid gap-3 sm:grid-cols-2">
        {["mutual_nda", "non_circumvention"].map((type) => {
          const agreement = agreementFor(type);
          const signed = agreement?.status === "signed";
          return (
            <div key={type} className="rounded-md border border-[#E2E8F0] p-4">
              <div className="flex items-start justify-between gap-2">
                <div className="min-w-0">
                  <p className="text-sm font-semibold text-foreground">{TERMS[type].title}</p>
                  <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#64748B]">
                    {TERMS[type].term}
                  </p>
                </div>
                <StatusPill tone={signed ? "success" : "warning"}>
                  {signed ? (
                    <>
                      <CheckCircle2 className="h-3 w-3" /> Signed
                    </>
                  ) : (
                    "Awaiting signature"
                  )}
                </StatusPill>
              </div>
              <p className="mt-2 text-xs leading-relaxed text-[#64748B]">{TERMS[type].body}</p>
              {signed ? (
                <p className="mt-3 border-t border-[#E2E8F0] pt-2.5 text-xs text-[#475569]">
                  Signed by <span className="font-medium">{agreement.signatory_name}</span>
                  {agreement.signatory_capacity ? `, ${agreement.signatory_capacity}` : ""} on{" "}
                  {formatDate(agreement.signed_date)}
                  {agreement.effective_until ? ` · in force until ${formatDate(agreement.effective_until)}` : ""}
                </p>
              ) : (
                <button
                  type="button"
                  onClick={() => setSigning(type)}
                  disabled={locked}
                  className="mt-3 inline-flex min-h-[40px] items-center gap-2 rounded-md bg-primary px-3 text-sm font-medium text-white transition-colors hover:bg-primary/90 disabled:opacity-40"
                >
                  <PenLine className="h-4 w-4" /> Sign now
                </button>
              )}
            </div>
          );
        })}
      </div>
      {signing && (
        <SignDialog
          agreementType={signing}
          context={context}
          open={!!signing}
          onOpenChange={(next) => !next && setSigning(null)}
        />
      )}
    </Panel>
  );
}