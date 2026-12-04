import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole, ROLE_LABEL } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import ClientOverview from "@/components/dashboard/ClientOverview";
import StaffOverview from "@/components/dashboard/StaffOverview";
import { getPortalContext } from "@/lib/server-fns";
import { getStaffOverview } from "@/lib/staff-fns";

export const Route = createFileRoute("/_authed/")({
  head: () => ({ meta: [{ title: "Portal Overview — Tshusumetso Financial Solutions" }] }),
  component: OverviewPage,
});

function OverviewPage() {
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
          eyebrow={`Signed in as ${ROLE_LABEL[role] ?? "Client"}`}
          title="Portal overview"
          description="One pipeline, three layers: onboarding and agreements, verification of uploaded evidence, then a single hand-off to the credit committee."
        />
        {isClient ? (
          portal.isLoading ? (
            <LoadingBlock label="Opening your client file…" />
          ) : portal.data ? (
            <ClientOverview context={portal.data} />
          ) : (
            <ErrorBlock error={portal.error} />
          )
        ) : staff.isLoading ? (
          <LoadingBlock label="Loading the pipeline…" />
        ) : staff.data ? (
          <StaffOverview overview={staff.data} />
        ) : (
          <ErrorBlock error={staff.error} />
        )}
      </div>
    </AppShell>
  );
}