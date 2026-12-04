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
import TeamPanel from "@/components/team/TeamPanel";
import { listTeam } from "@/lib/staff-fns";

export const Route = createFileRoute("/_authed/team")({
  head: () => ({ meta: [{ title: "Team & Access — Tshusumetso" }] }),
  component: TeamPage,
});

function TeamPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isAdmin = role === "admin";
  const team = useQuery({ queryKey: ["team"], queryFn: () => listTeam(), enabled: isAdmin });

  return (
    <AppShell role={role} user={user}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Administrator"
          title="Team & access"
          description="Who can reach each layer of the portal. Administrators see everything; credit analysts see the verification and committee layers; everyone else is a client and only ever sees their own file."
        />
        {!isAdmin ? (
          <Notice title="Administrator only">
            Only a Tshusumetso administrator can manage portal access.
          </Notice>
        ) : team.isLoading ? (
          <LoadingBlock label="Loading the team…" />
        ) : team.data ? (
          <Panel label={`${team.data.length} account(s)`} title="Portal access">
            <TeamPanel members={team.data} />
          </Panel>
        ) : (
          <ErrorBlock error={team.error} />
        )}
      </div>
    </AppShell>
  );
}