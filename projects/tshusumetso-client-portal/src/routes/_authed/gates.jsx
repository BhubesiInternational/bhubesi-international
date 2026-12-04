import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import Panel from "@/components/portal/Panel";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import Notice from "@/components/portal/Notice";
import GateTrack from "@/components/portal/GateTrack";
import GateEditor from "@/components/gates/GateEditor";
import { getPortalContext } from "@/lib/server-fns";

export const Route = createFileRoute("/_authed/gates")({
  head: () => ({ meta: [{ title: "Gate Framework 0–7 — Tshusumetso" }] }),
  component: GatesPage,
});

function GatesPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const portal = useQuery({
    queryKey: ["portal-context"],
    queryFn: () => getPortalContext(),
    enabled: role === "client",
  });
  const client = portal.data?.client;
  const editable = client?.stage === "onboarding";

  return (
    <AppShell role={role} user={user} clientName={client?.company_name} gates={client?.gates}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Step 2 · Governance"
          title="Gate framework 0–7"
          description="The stage-gate path from origination to financial close. Each gate records its own position and notes."
        />
        {role !== "client" ? (
          <Notice title="Client layer only">
            Clients record their own gate position. You can review it on the client file.
          </Notice>
        ) : portal.isLoading ? (
          <LoadingBlock label="Loading your gate framework…" />
        ) : portal.data ? (
          <>
            <Panel label="Progress" title="Stage-gate tracker">
              <GateTrack gates={client.gates} />
            </Panel>
            <Panel
              label={editable ? "Editable" : "Locked for review"}
              title="Gate detail"
              bodyClassName="space-y-2"
            >
              {!editable && (
                <p className="mb-2 rounded-md bg-[#F4F7FA] px-3 py-2 text-xs text-[#475569]">
                  This pack has been submitted, so gates are now advanced by Tshusumetso.
                </p>
              )}
              <GateEditor clientId={client.id} gates={client.gates} editable={editable} />
            </Panel>
          </>
        ) : (
          <ErrorBlock error={portal.error} />
        )}
      </div>
    </AppShell>
  );
}