import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Check, Loader2 } from "lucide-react";
import { toast } from "sonner";
import Panel from "@/components/portal/Panel";
import StatusPill from "@/components/portal/StatusPill";
import { FieldGrid, RepeatableStep } from "@/components/onboarding/fields";
import { ONBOARDING_STEPS, buildOnboardingState } from "@/components/onboarding/config";
import { saveOnboarding } from "@/lib/server-fns";
import { formatDateTime } from "@/lib/format";
import { cn } from "@/lib/utils";

function StepReview({ values, steps, locked }) {
  const filled = (v) => (Array.isArray(v) ? v.length > 0 : String(v ?? "").trim().length > 0);
  return (
    <div className="space-y-4">
      <div className="grid gap-2 sm:grid-cols-2">
        {steps
          .filter((s) => s.kind !== "review")
          .map((step) => {
            const complete =
              step.kind === "fields"
                ? step.fields.filter((f) => filled(values[f.key])).length
                : (values[step.key] || []).length;
            const ok = typeof complete === "number" ? complete > 0 : complete === step.fields.length;
            return (
              <div
                key={step.key}
                className="flex items-center justify-between gap-3 rounded-md border border-[#E2E8F0] px-3 py-2.5"
              >
                <span className="text-sm">{step.label}</span>
                <StatusPill tone={ok ? "success" : "warning"}>
                  {step.kind === "fields"
                    ? `${complete}/${step.fields.length}`
                    : `${complete} captured`}
                </StatusPill>
              </div>
            );
          })}
      </div>
      <p className="text-xs leading-relaxed text-[#64748B]">
        {locked
          ? "This pack is locked while Tshusumetso reviews it."
          : "Submitting confirms the information is accurate and complete. Tshusumetso verifies it against your uploaded documents."}
      </p>
    </div>
  );
}

export default function OnboardingWizard({ context, onSaved }) {
  const queryClient = useQueryClient();
  const locked = context.client.stage !== "onboarding";
  const [values, setValues] = useState(() => buildOnboardingState(context.onboarding));
  const [stepIndex, setStepIndex] = useState(0);
  const step = ONBOARDING_STEPS[stepIndex];

  const mutation = useMutation({
    mutationFn: (submit) => saveOnboarding({ data: { clientId: context.client.id, payload: values, submit } }),
    onSuccess: async (_res, submit) => {
      toast.success(submit ? "Onboarding pack submitted" : "Progress saved");
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
      onSaved?.();
    },
    onError: (error) => toast.error(error?.message || "Could not save the onboarding pack"),
  });

  const setField = (key, value) => setValues((prev) => ({ ...prev, [key]: value }));
  const setList = (key, value) => setValues((prev) => ({ ...prev, [key]: value }));

  return (
    <div className="grid gap-6 lg:grid-cols-[240px_1fr]">
      <nav className="lg:sticky lg:top-24 lg:self-start">
        <ol className="flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:overflow-visible lg:pb-0">
          {ONBOARDING_STEPS.map((item, index) => {
            const active = index === stepIndex;
            return (
              <li key={item.key} className="shrink-0 lg:shrink">
                <button
                  type="button"
                  onClick={() => setStepIndex(index)}
                  className={cn(
                    "flex w-full min-h-[44px] items-center gap-2.5 whitespace-nowrap rounded-md px-3 py-2 text-left text-sm transition-colors",
                    active
                      ? "bg-primary text-white"
                      : "bg-white text-[#475569] ring-1 ring-inset ring-[#E2E8F0] hover:bg-slate-50",
                  )}
                >
                  <span
                    className={cn(
                      "flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[10px] font-semibold",
                      active ? "bg-white/20 text-white" : "bg-[#F1F5F9] text-[#64748B]",
                    )}
                  >
                    {index + 1}
                  </span>
                  <span className="truncate">{item.label}</span>
                </button>
              </li>
            );
          })}
        </ol>
      </nav>

      <div className="min-w-0 space-y-4">
        <Panel
          label={`Step ${stepIndex + 1} of ${ONBOARDING_STEPS.length}`}
          title={step.label}
          action={
            context.onboarding?.status === "submitted" ? (
              <StatusPill tone="success">
                <Check className="h-3 w-3" /> Submitted
              </StatusPill>
            ) : (
              <StatusPill tone="neutral">Draft</StatusPill>
            )
          }
        >
          <p className="mb-4 text-xs text-[#64748B]">{step.blurb}</p>
          {step.kind === "fields" && (
            <FieldGrid
              fields={step.fields}
              values={values}
              onChange={setField}
              disabled={locked || mutation.isPending}
            />
          )}
          {step.kind === "repeatable" && (
            <RepeatableStep
              fields={step.fields}
              items={values[step.key]}
              onChange={(next) => setList(step.key, next)}
              itemLabel={step.itemLabel}
              addLabel={step.addLabel}
              disabled={locked || mutation.isPending}
            />
          )}
          {step.kind === "review" && (
            <StepReview values={values} steps={ONBOARDING_STEPS} locked={locked} />
          )}
        </Panel>

        {context.onboarding?.submitted_date && (
          <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#94A3B8]">
            Submitted {formatDateTime(context.onboarding.submitted_date)}
          </p>
        )}

        <div className="flex flex-wrap items-center gap-2">
          <button
            type="button"
            onClick={() => setStepIndex((i) => Math.max(0, i - 1))}
            disabled={stepIndex === 0}
            className="inline-flex min-h-[44px] items-center rounded-md border border-[#E2E8F0] bg-white px-4 text-sm font-medium text-[#475569] transition-colors hover:bg-slate-50 disabled:opacity-40"
          >
            Back
          </button>
          {stepIndex < ONBOARDING_STEPS.length - 1 ? (
            <>
              <button
                type="button"
                onClick={() => mutation.mutate(false)}
                disabled={locked || mutation.isPending}
                className="inline-flex min-h-[44px] items-center gap-2 rounded-md border border-[#1A3B63]/20 bg-white px-4 text-sm font-medium text-primary transition-colors hover:bg-[#1A3B63]/5 disabled:opacity-40"
              >
                {mutation.isPending && <Loader2 className="h-4 w-4 animate-spin" />} Save progress
              </button>
              <button
                type="button"
                onClick={() => setStepIndex((i) => Math.min(ONBOARDING_STEPS.length - 1, i + 1))}
                className="inline-flex min-h-[44px] items-center rounded-md bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary/90"
              >
                Continue
              </button>
            </>
          ) : (
            <button
              type="button"
              onClick={() => mutation.mutate(true)}
              disabled={locked || mutation.isPending}
              className="inline-flex min-h-[44px] items-center gap-2 rounded-md bg-[#127369] px-4 text-sm font-medium text-white transition-colors hover:bg-[#0f6157] disabled:opacity-40"
            >
              {mutation.isPending && <Loader2 className="h-4 w-4 animate-spin" />}
              {context.onboarding?.status === "submitted" ? "Re-submit onboarding" : "Submit onboarding"}
            </button>
          )}
        </div>
      </div>
    </div>
  );
}