import { createFileRoute } from "@tanstack/react-router";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { Trash2 } from "lucide-react";
import { toast } from "sonner";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import Panel from "@/components/portal/Panel";
import Stat from "@/components/portal/Stat";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import Notice from "@/components/portal/Notice";
import UploadPanel from "@/components/documents/UploadPanel";
import DocumentList from "@/components/documents/DocumentList";
import SubmitPackButton from "@/components/documents/SubmitPackButton";
import { getPortalContext, removeDocument } from "@/lib/server-fns";

export const Route = createFileRoute("/_authed/documents")({
  head: () => ({ meta: [{ title: "Verification & Uploads — Tshusumetso" }] }),
  component: DocumentsPage,
});

function DocumentsPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const queryClient = useQueryClient();
  const portal = useQuery({
    queryKey: ["portal-context"],
    queryFn: () => getPortalContext(),
    enabled: role === "client",
  });

  const remove = useMutation({
    mutationFn: (documentId) => removeDocument({ data: { documentId } }),
    onSuccess: async () => {
      toast.success("Document removed");
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
    },
    onError: (error) => toast.error(error?.message || "Could not remove the document"),
  });

  const client = portal.data?.client;
  const stats = portal.data?.stats;
  const uploadsOpen = client?.stage === "onboarding" || client?.stage === "verification";

  return (
    <AppShell role={role} user={user} clientName={client?.company_name} gates={client?.gates}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Step 3 · Evidence"
          title="Verification & uploads"
          description="Every due diligence document is held privately, verified by the credit analyst, then purged the moment the pack goes to the credit committee."
        />
        {role !== "client" ? (
          <Notice title="Client layer only">
            Verification is handled in the analyst queue. Open a client file to review its documents.
          </Notice>
        ) : portal.isLoading ? (
          <LoadingBlock label="Loading your documents…" />
        ) : portal.data ? (
          <div className="grid gap-6 lg:grid-cols-5">
            <div className="space-y-6 lg:col-span-3">
              <Panel label="Upload" title="Add due diligence documents">
                {uploadsOpen ? (
                  <UploadPanel clientId={client.id} />
                ) : (
                  <p className="rounded-md bg-[#F4F7FA] px-3 py-2.5 text-xs text-[#475569]">
                    Uploads are closed — this pack has been released to the credit committee and its
                    documents purged.
                  </p>
                )}
              </Panel>

              <Panel
                label={`${portal.data.documents.length} document(s)`}
                title="Your documents"
                bodyClassName="py-2"
              >
                <DocumentList
                  documents={portal.data.documents}
                  emptyText="No documents yet. Upload your CIPC registration, tax clearance and financials to begin."
                  renderActions={(doc) =>
                    uploadsOpen ? (
                      <button
                        type="button"
                        onClick={() => remove.mutate(doc.id)}
                        className="inline-flex h-9 w-9 items-center justify-center rounded-md text-[#94A3B8] transition-colors hover:bg-red-50 hover:text-red-600"
                        aria-label={`Remove ${doc.title}`}
                      >
                        <Trash2 className="h-4 w-4" />
                      </button>
                    ) : null
                  }
                />
              </Panel>
            </div>

            <div className="space-y-6 lg:col-span-2">
              <Panel label="Readiness" title="Pack position">
                <div className="grid grid-cols-2 gap-3">
                  <Stat value={stats.verified} label="Verified" tone="success" />
                  <Stat value={stats.pending} label="Awaiting verification" tone={stats.pending ? "warning" : undefined} />
                  <Stat value={stats.rejected} label="Queried" tone={stats.rejected ? "danger" : undefined} />
                  <Stat value={stats.documentsTotal} label="Total uploaded" />
                </div>
                <SubmitPackButton context={portal.data} className="mt-4" />
              </Panel>
            </div>
          </div>
        ) : (
          <ErrorBlock error={portal.error} />
        )}
      </div>
    </AppShell>
  );
}