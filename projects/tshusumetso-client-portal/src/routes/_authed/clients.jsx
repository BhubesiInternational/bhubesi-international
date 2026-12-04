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
import ClientTable from "@/components/staff/ClientTable";
import { getStaffOverview } from "@/lib/staff-fns";

export const Route = createFileRoute("/_authed/clients")({
  head: () => ({ meta: [{ title: "Client Files — Tshusumetso" }] }),
  component: ClientsPage,
});

function ClientsPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isStaff = role !== "client";
  const staff = useQuery({
    queryKey: ["staff-overview"],
    queryFn: () => getStaffOverview(),
    enabled: isStaff,
  });

  return (
    <AppShell role={role} user={user}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Staff layer"
          title="Client files"
          description="Every client in the pipeline, with its stage, verification position and committee reference."
        />
        {!isStaff ? (
          <Notice title="Staff layer only">
            Client files are visible to Tshusumetso administrators and credit analysts.
          </Notice>
        ) : staff.isLoading ? (
          <LoadingBlock label="Loading client files…" />
        ) : staff.data ? (
          <Panel label={`${staff.data.clients.length} file(s)`} title="Pipeline" bodyClassName="p-0">
            <ClientTable clients={staff.data.clients} />
          </Panel>
        ) : (
          <ErrorBlock error={staff.error} />
        )}
      </div>
    </AppShell>
  );
}