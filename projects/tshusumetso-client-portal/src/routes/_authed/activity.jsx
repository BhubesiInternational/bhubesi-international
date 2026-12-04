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
import ActivityList from "@/components/portal/ActivityList";
import { getActivityLog } from "@/lib/staff-fns";

export const Route = createFileRoute("/_authed/activity")({
  head: () => ({ meta: [{ title: "Activity Log — Tshusumetso" }] }),
  component: ActivityPage,
});

function ActivityPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isAdmin = role === "admin";
  const log = useQuery({ queryKey: ["activity-log"], queryFn: () => getActivityLog(), enabled: isAdmin });

  const names = new Map((log.data?.clients ?? []).map((c) => [c.id, c.company_name]));

  return (
    <AppShell role={role} user={user}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Administrator"
          title="Activity log"
          description="Every action taken in the portal, by every layer, in one trail."
        />
        {!isAdmin ? (
          <Notice title="Administrator only">
            The full audit trail is available to Tshusumetso administrators.
          </Notice>
        ) : log.isLoading ? (
          <LoadingBlock label="Loading the audit trail…" />
        ) : log.data ? (
          <Panel label={`${log.data.activity.length} entry(ies)`} title="Portal activity">
            <ul className="divide-y divide-[#E2E8F0]">
              {log.data.activity.map((entry) => (
                <li key={entry.id} className="py-3 first:pt-0 last:pb-0">
                  <ActivityList items={[entry]} />
                  <p className="ml-4.5 mt-1 font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
                    {names.get(entry.client_id) || "Portal"}
                  </p>
                </li>
              ))}
            </ul>
          </Panel>
        ) : (
          <ErrorBlock error={log.error} />
        )}
      </div>
    </AppShell>
  );
}