import { Link } from "@tanstack/react-router";
import { ArrowRight, CheckCircle2, Circle } from "lucide-react";
import Panel from "@/components/portal/Panel";
import StatusPill, { STAGE } from "@/components/portal/StatusPill";
import GateTrack, { GATE_LABELS } from "@/components/portal/GateTrack";
import Stat from "@/components/portal/Stat";
import ActivityList from "@/components/portal/ActivityList";
import DocumentList from "@/components/documents/DocumentList";
import UploadPanel from "@/components/documents/UploadPanel";
import SubmitPackButton from "@/components/documents/SubmitPackButton";
import { formatDate } from "@/lib/format";

function Row({ label, children }) {
  return (
    <div className="flex items-center justify-between gap-3 border-b border-[#E2E8F0] py-2.5 first:pt-0 last:border-0 last:pb-0">
      <span className="text-xs text-[#64748B]">{label}</span>
      <div className="min-w-0 text-right">{children}</div>
    </div>
  );
}

function Checkpoint({ done, label }) {
  return (
    <div className="flex items-center gap-2">
      {done ? (
        <CheckCircle2 className="h-4 w-4 shrink-0 text-[#127369]" aria-hidden="true" />
      ) : (
        <Circle className="h-4 w-4 shrink-0 text-slate-300" aria-hidden="true" />
      )}
      <span className={`text-xs ${done ? "text-foreground" : "text-[#64748B]"}`}>{label}</span>
    </div>
  );
}

export default function ClientOverview({ context }) {
  const { client, agreements, documents, stats, activity, onboarding } = context;
  const stage = STAGE[client.stage] ?? STAGE.onboarding;
  const nda = agreements.find((a) => a.agreement_type === "mutual_nda");
  const nc = agreements.find((a) => a.agreement_type === "non_circumvention");
  const locked = client.stage !== "onboarding";

  return (
    <div className="grid gap-6 lg:grid-cols-5">
      <div className="space-y-6 lg:col-span-3">
        <Panel
          label="Step 1 · Engagement"
          title="Onboarding & mutual NDA"
          action={<StatusPill tone={stage.tone}>{stage.label}</StatusPill>}
        >
          <Row label="Client entity">
            <span className="text-sm font-medium">{client.company_name}</span>
          </Row>
          <Row label="Registration">
            <span className="font-mono text-xs">{client.registration_number || "—"}</span>
          </Row>
          <Row label="Onboarding form">
            <StatusPill tone={stats.onboardingSubmitted ? "success" : "warning"}>
              {stats.onboardingSubmitted ? "Submitted" : "In progress"}
            </StatusPill>
          </Row>
          <Row label="Mutual NDA (36-month term)">
            <StatusPill tone={stats.ndaSigned ? "success" : "warning"}>
              {stats.ndaSigned ? `Signed ${formatDate(nda.signed_date)}` : "Awaiting signature"}
            </StatusPill>
          </Row>
          <Row label="Non-circumvention (24 months)">
            <StatusPill tone={stats.ncSigned ? "success" : "warning"}>
              {stats.ncSigned ? `Signed ${formatDate(nc.signed_date)}` : "Awaiting signature"}
            </StatusPill>
          </Row>
          <div className="mt-4">
            <Link
              to="/portal/onboarding"
              className="inline-flex min-h-[44px] items-center gap-1.5 rounded-md border border-[#1A3B63]/20 px-4 text-sm font-medium text-primary transition-colors hover:bg-[#1A3B63]/5"
            >
              {locked ? "View onboarding pack" : "Continue onboarding"} <ArrowRight className="h-3.5 w-3.5" />
            </Link>
          </div>
        </Panel>

        <Panel
          label="Step 2 · Governance"
          title="Gate framework 0–7"
          action={
            <Link to="/portal/gates" className="inline-flex items-center gap-1 text-xs font-medium text-[#127369] hover:underline">
              Open <ArrowRight className="h-3 w-3" />
            </Link>
          }
        >
          <GateTrack gates={client.gates} />
          <div className="mt-4 flex items-center justify-between rounded-md bg-[#F4F7FA] px-3 py-2.5">
            <div>
              <p className="label-mono text-[10px]">Current gate</p>
              <p className="text-sm font-medium text-foreground">
                Gate {stats.currentGate} · {GATE_LABELS[stats.currentGate]}
              </p>
            </div>
            <StatusPill tone="info">
              {stats.gatesComplete} of 8 cleared
            </StatusPill>
          </div>
        </Panel>

        <Panel label="Step 3 · Evidence" title="Verification & uploads" bodyClassName="space-y-4">
          <UploadPanel clientId={client.id} disabled={client.stage !== "onboarding" && client.stage !== "verification"} />
          <DocumentList
            documents={documents.slice(0, 4)}
            emptyText="No documents uploaded yet."
          />
          {documents.length > 4 && (
            <Link to="/portal/documents" className="inline-flex items-center gap-1 text-xs font-medium text-[#127369] hover:underline">
              View all {documents.length} documents <ArrowRight className="h-3 w-3" />
            </Link>
          )}
        </Panel>
      </div>

      <div className="space-y-6 lg:col-span-2">
        <Panel label="Live position" title="Operational summary">
          <div className="grid grid-cols-2 gap-3">
            <Stat value={`${stats.verified}/${stats.documentsTotal}`} label="Documents verified" />
            <Stat value={stats.pending} label="Awaiting verification" tone={stats.pending ? "warning" : undefined} />
            <Stat value={stats.rejected} label="Open queries" tone={stats.rejected ? "danger" : undefined} />
            <Stat value={`${stats.gatesComplete}/8`} label="Gates cleared" />
          </div>
          <div className="mt-4 space-y-2">
            <Checkpoint done={stats.onboardingSubmitted} label="Onboarding form submitted" />
            <Checkpoint done={stats.agreementsSigned} label="Both agreements executed" />
            <Checkpoint done={stats.documentsTotal > 0} label="Documents uploaded" />
            <Checkpoint done={stats.allVerified} label="All documents verified" />
            <Checkpoint done={client.stage !== "onboarding"} label="Pack submitted for verification" />
            <Checkpoint done={client.stage === "committee" || client.stage === "approved"} label="Released to credit committee" />
          </div>
          <SubmitPackButton context={context} className="mt-4" />
        </Panel>

        <Panel label="Audit trail" title="Recent activity">
          <ActivityList items={activity.slice(0, 6)} />
        </Panel>

        {onboarding?.status === "submitted" && (
          <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#94A3B8]">
            Onboarding submitted {formatDate(onboarding.submitted_date)}
          </p>
        )}
      </div>
    </div>
  );
}