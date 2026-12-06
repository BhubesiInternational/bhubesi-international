import { createFileRoute, Link } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { ArrowLeft } from "lucide-react";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import Panel from "@/components/portal/Panel";
import Stat from "@/components/portal/Stat";
import StatusPill, { STAGE } from "@/components/portal/StatusPill";
import GateTrack from "@/components/portal/GateTrack";
import ActivityList from "@/components/portal/ActivityList";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import Notice from "@/components/portal/Notice";
import DocumentList from "@/components/documents/DocumentList";
import ReviewActions from "@/components/staff/ReviewActions";
import OnboardingSummary from "@/components/staff/OnboardingSummary";
import SubmissionCard from "@/components/committee/SubmissionCard";
import ReleaseButton from "@/components/committee/ReleaseButton";
import { getClientFile } from "@/lib/staff-fns";
import { formatDate } from "@/lib/format";

export const Route = createFileRoute("/portal/clients/$clientId")({
  head: () => ({ meta: [{ title: "Client File — Tshusumetso" }] }),
  component: ClientFilePage,
});

function ClientFilePage() {
  const { clientId } = Route.useParams();
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isStaff = role !== "client";

  const query = useQuery({
    queryKey: ["client-file", clientId],
    queryFn: () => getClientFile({ data: { clientId } }),
    enabled: isStaff,
  });

  const data = query.data;
  const stage = data ? STAGE[data.client.stage] ?? STAGE.onboarding : null;
  const canRelease =
    !!data &&
    data.client.stage === "verification" &&
    data.stats.allVerified &&
    data.stats.onboardingSubmitted &&
    data.stats.agreementsSigned;

  return (
    <AppShell role={role} user={user} clientName={data?.client.company_name} gates={data?.client.gates}>
      <div className="space-y-6">
        <Link
          to="/portal/clients"
          className="inline-flex items-center gap-1.5 text-xs font-medium text-[#127369] hover:underline"
        >
          <ArrowLeft className="h-3.5 w-3.5" /> All client files
        </Link>

        {!isStaff ? (
          <Notice title="Staff layer only">
            Client files are visible to Tshusumetso administrators and credit analysts.
          </Notice>
        ) : query.isLoading ? (
          <LoadingBlock label="Opening the client file…" />
        ) : data ? (
          <>
            <PageHeader
              eyebrow={`${data.client.registration_number || "No registration on file"}`}
              title={data.client.company_name}
              description={`Signatory: ${data.client.signatory_name || "—"} · ${data.client.client_user_email || "no login linked"}`}
              actions={stage ? <StatusPill tone={stage.tone}>{stage.label}</StatusPill> : null}
            />

            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
              <Stat value={`${data.stats.verified}/${data.stats.documentsTotal}`} label="Documents verified" />
              <Stat value={data.stats.rejected} label="Open queries" tone={data.stats.rejected ? "danger" : undefined} />
              <Stat value={`${data.stats.gatesComplete}/8`} label="Gates cleared" />
              <Stat value={data.submission ? data.submission.reference : "—"} label="Committee reference" />
            </div>

            <div className="grid gap-6 lg:grid-cols-5">
              <div className="space-y-6 lg:col-span-3">
                <Panel label="Submission" title="Onboarding pack">
                  <OnboardingSummary onboarding={data.onboarding} />
                </Panel>

                <Panel label="Agreements" title="Mutual NDA & non-circumvention">
                  <ul className="space-y-2">
                    {data.agreements.map((agreement) => (
                      <li
                        key={agreement.id}
                        className="flex flex-wrap items-center justify-between gap-2 rounded-md border border-[#E2E8F0] px-3 py-2.5"
                      >
                        <div className="min-w-0">
                          <p className="text-sm font-medium">
                            {agreement.agreement_type === "mutual_nda"
                              ? "Mutual non-disclosure agreement"
                              : "Non-circumvention agreement"}
                          </p>
                          {agreement.status === "signed" && (
                            <p className="font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
                              {agreement.signatory_name} · {agreement.signatory_capacity} ·{" "}
                              {formatDate(agreement.signed_date)}
                            </p>
                          )}
                        </div>
                        <StatusPill tone={agreement.status === "signed" ? "success" : "warning"}>
                          {agreement.status === "signed" ? "Signed" : "Pending"}
                        </StatusPill>
                      </li>
                    ))}
                  </ul>
                </Panel>

                <Panel label="Due diligence" title="Documents" bodyClassName="space-y-2">
                  <DocumentList
                    documents={data.documents}
                    emptyText="No documents held. They are purged once the pack is released."
                    renderActions={(doc) => <ReviewActions doc={doc} />}
                  />
                  <div className="mt-3 border-t border-[#E2E8F0] pt-3">
                    <ReleaseButton
                      client={data.client}
                      disabled={!canRelease}
                      disabledReason={
                        data.client.stage !== "verification"
                          ? "The pack must be in verification before it can be released."
                          : "Every document must be verified, the onboarding form submitted and both agreements executed."
                      }
                    />
                  </div>
                </Panel>
              </div>

              <div className="space-y-6 lg:col-span-2">
                <Panel label="Governance" title="Gate framework">
                  <GateTrack gates={data.client.gates} />
                </Panel>
                {data.submission && (
                  <Panel label="Committee" title="Released pack">
                    <SubmissionCard submission={data.submission} />
                  </Panel>
                )}
                <Panel label="Audit trail" title="Activity">
                  <ActivityList items={data.activity} />
                </Panel>
              </div>
            </div>
          </>
        ) : (
          <ErrorBlock error={query.error} />
        )}
      </div>
    </AppShell>
  );
}