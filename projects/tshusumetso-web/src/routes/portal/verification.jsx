import { createFileRoute, Link } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import Panel from "@/components/portal/Panel";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import Notice from "@/components/portal/Notice";
import DocumentList from "@/components/documents/DocumentList";
import ReviewActions from "@/components/staff/ReviewActions";
import { getStaffOverview } from "@/lib/staff-fns";

export const Route = createFileRoute("/portal/verification")({
  head: () => ({ meta: [{ title: "Verification Queue — Tshusumetso" }] }),
  component: VerificationPage,
});

function VerificationPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isStaff = role !== "client";
  const staff = useQuery({
    queryKey: ["staff-overview"],
    queryFn: () => getStaffOverview(),
    enabled: isStaff,
  });

  const queue = staff.data?.queue ?? [];
  const byClient = new Map((staff.data?.clients ?? []).map((c) => [c.id, c]));

  return (
    <AppShell role={role} user={user}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Staff layer"
          title="Verification queue"
          description="Documents the client has uploaded and that still need a verification decision. Once everything is verified the pack can be released to the credit committee."
        />
        {!isStaff ? (
          <Notice title="Staff layer only">
            The verification queue belongs to the credit analyst layer.
          </Notice>
        ) : staff.isLoading ? (
          <LoadingBlock label="Loading the verification queue…" />
        ) : staff.data ? (
          <Panel
            label={`${queue.length} awaiting a decision`}
            title="Documents to verify"
            bodyClassName="space-y-4"
          >
            {queue.length === 0 ? (
              <p className="py-6 text-center text-sm text-[#64748B]">
                Nothing in the queue. Every uploaded document has been verified.
              </p>
            ) : (
              Object.entries(
                queue.reduce((groups, doc) => {
                  const key = doc.client_id;
                  groups[key] = [...(groups[key] || []), doc];
                  return groups;
                }, {}),
              ).map(([clientId, docs]) => {
                const client = byClient.get(clientId);
                return (
                  <div key={clientId} className="rounded-md border border-[#E2E8F0]">
                    <div className="flex flex-wrap items-center justify-between gap-2 border-b border-[#E2E8F0] bg-[#F4F7FA] px-4 py-2.5">
                      <p className="text-sm font-medium">{client?.company_name || "Client"}</p>
                      <Link
                        to="/portal/clients/$clientId"
                        params={{ clientId }}
                        className="text-xs font-medium text-[#127369] hover:underline"
                      >
                        Open file
                      </Link>
                    </div>
                    <div className="px-4 py-1">
                      <DocumentList documents={docs} renderActions={(doc) => <ReviewActions doc={doc} />} />
                    </div>
                  </div>
                );
              })
            )}
          </Panel>
        ) : (
          <ErrorBlock error={staff.error} />
        )}
      </div>
    </AppShell>
  );
}