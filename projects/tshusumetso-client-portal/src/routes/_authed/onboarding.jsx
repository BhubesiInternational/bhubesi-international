import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import Notice from "@/components/portal/Notice";
import AgreementPanel from "@/components/onboarding/AgreementPanel";
import OnboardingWizard from "@/components/onboarding/OnboardingWizard";
import { getPortalContext } from "@/lib/server-fns";

export const Route = createFileRoute("/_authed/onboarding")({
  head: () => ({ meta: [{ title: "Onboarding & NDA — Tshusumetso" }] }),
  component: OnboardingPage,
});

function OnboardingPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const portal = useQuery({
    queryKey: ["portal-context"],
    queryFn: () => getPortalContext(),
    enabled: role === "client",
  });

  const client = portal.data?.client;

  return (
    <AppShell role={role} user={user} clientName={client?.company_name} gates={client?.gates}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Step 1 · Engagement"
          title="Onboarding & NDA"
          description="Execute the mutual NDA and non-circumvention agreement, then complete the onboarding pack that the credit analyst verifies."
        />
        {role !== "client" ? (
          <Notice title="Client layer only">
            Onboarding packs are completed by the client. Open a client file from Client Files to read
            theirs.
          </Notice>
        ) : portal.isLoading ? (
          <LoadingBlock label="Opening your onboarding pack…" />
        ) : portal.data ? (
          <>
            <AgreementPanel context={portal.data} />
            <OnboardingWizard context={portal.data} />
          </>
        ) : (
          <ErrorBlock error={portal.error} />
        )}
      </div>
    </AppShell>
  );
}