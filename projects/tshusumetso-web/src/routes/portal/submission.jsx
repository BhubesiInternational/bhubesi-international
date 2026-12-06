import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import Panel from "@/components/portal/Panel";
import StatusPill from "@/components/portal/StatusPill";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import SubmissionCard from "@/components/committee/SubmissionCard";
import DecisionDialog from "@/components/committee/DecisionDialog";
import { getPortalContext } from "@/lib/server-fns";
import { getStaffOverview } from "@/lib/staff-fns";
import { formatDate } from "@/lib/format";

export const Route = createFileRoute("/portal/submission")({
  head: () => ({ meta: [{ title: "Credit Committee — Tshusumetso" }] }),
  component: SubmissionPage,
});

function ClientSubmission({ context }) {
  const { client, submission, stats } = context;
  const atCommittee = client.stage === "committee" || client.stage === "approved" || client.stage === "declined";

  return (
    <div className="grid gap-6 lg:grid-cols-5">
      <div className="space-y-6 lg:col-span-3">
        <Panel label="Hand-off" title="Credit committee pack">
          {submission ? (
            <SubmissionCard submission={submission} />
          ) : (
            <div className="space-y-3">
              <p className="text-sm text-[#475569]">
                Nothing has been released yet. Once Tshusumetso has verified every document, the pack is
                sent to the credit committee and the uploads are purged.
              </p>
              <div className="rounded-md bg-[#F4F7FA] px-3 py-2.5 text-xs text-[#475569]">
                {atCommittee
                  ? "Your pack is with the credit committee."
                  : client.stage === "verification"
                    ? "Your pack is in verification with the credit analyst."
                    : "Complete onboarding, sign both agreements and upload your documents to submit the pack."}
              </div>
            </div>
          )}
        </Panel>
      </div>
      <div className="space-y-6 lg:col-span-2">
        <Panel label="Checklist" title="What the committee receives">
          <ul className="space-y-2 text-sm">
            <li className="flex items-center justify-between gap-2">
              <span>Onboarding pack</span>
              <StatusPill tone={stats.onboardingSubmitted ? "success" : "warning"}>
                {stats.onboardingSubmitted ? "Submitted" : "Pending"}
              </StatusPill>
            </li>
            <li className="flex items-center justify-between gap-2">
              <span>Mutual NDA & non-circumvention</span>
              <StatusPill tone={stats.agreementsSigned ? "success" : "warning"}>
                {stats.agreementsSigned ? "Executed" : "Pending"}
              </StatusPill>
            </li>
            <li className="flex items-center justify-between gap-2">
              <span>Documents verified</span>
              <StatusPill tone={stats.allVerified ? "success" : "warning"}>
                {stats.verified}/{stats.documentsTotal}
              </StatusPill>
            </li>
            <li className="flex items-center justify-between gap-2">
              <span>Gates cleared</span>
              <StatusPill tone="info">{stats.gatesComplete}/8</StatusPill>
            </li>
          </ul>
          <Link
            to="/portal/documents"
            className="mt-4 inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-[#1A3B63]/20 px-4 text-sm font-medium text-primary transition-colors hover:bg-[#1A3B63]/5"
          >
            Open verification & uploads
          </Link>
        </Panel>
      </div>
    </div>
  );
}

function StaffSubmissions({ overview }) {
  const [active, setActive] = useState(null);
  const submissions = overview.submissions;

  return (
    <div className="space-y-6">
      <Panel label={`${submissions.length} submission(s)`} title="Credit committee queue" bodyClassName="space-y-3">
        {submissions.length === 0 ? (
          <p className="py-6 text-center text-sm text-[#64748B]">
            No packs have been released to the credit committee yet.
          </p>
        ) : (
          submissions.map((submission) => (
            <div key={submission.id} className="space-y-2">
              <SubmissionCard submission={submission} showClient />
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  onClick={() => setActive(submission)}
                  className="inline-flex min-h-[40px] items-center rounded-md bg-primary px-3 text-sm font-medium text-white transition-colors hover:bg-primary/90"
                >
                  Record decision
                </button>
                <Link
                  to="/portal/clients/$clientId"
                  params={{ clientId: submission.client_id }}
                  className="inline-flex min-h-[40px] items-center rounded-md border border-[#E2E8F0] px-3 text-sm font-medium text-[#475569] transition-colors hover:bg-slate-50"
                >
                  Open client file
                </Link>
                <span className="font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
                  Released {formatDate(submission.submitted_date)}
                </span>
              </div>
            </div>
          ))
        )}
      </Panel>
      {active && (
        <DecisionDialog submission={active} open={!!active} onOpenChange={(next) => !next && setActive(null)} />
      )}
    </div>
  );
}

function SubmissionPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isClient = role === "client";

  const portal = useQuery({
    queryKey: ["portal-context"],
    queryFn: () => getPortalContext(),
    enabled: isClient,
  });
  const staff = useQuery({
    queryKey: ["staff-overview"],
    queryFn: () => getStaffOverview(),
    enabled: !isClient,
  });

  const client = portal.data?.client;

  return (
    <AppShell role={role} user={user} clientName={client?.company_name} gates={client?.gates}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Step 4 · Committee"
          title="Credit committee"
          description="The single hand-off point. Verified packs are released here and the uploaded documents are purged at the same moment."
        />
        {isClient ? (
          portal.isLoading ? (
            <LoadingBlock label="Loading your committee position…" />
          ) : portal.data ? (
            <ClientSubmission context={portal.data} />
          ) : (
            <ErrorBlock error={portal.error} />
          )
        ) : staff.isLoading ? (
          <LoadingBlock label="Loading committee queue…" />
        ) : staff.data ? (
          <StaffSubmissions overview={staff.data} />
        ) : (
          <ErrorBlock error={staff.error} />
        )}
      </div>
    </AppShell>
  );
}