import { Link } from "@tanstack/react-router";
import { ArrowRight } from "lucide-react";
import Panel from "@/components/portal/Panel";
import StatusPill, { DOC_STATUS, STAGE } from "@/components/portal/StatusPill";
import Stat from "@/components/portal/Stat";
import ActivityList from "@/components/portal/ActivityList";
import { formatDate } from "@/lib/format";

export default function StaffOverview({ overview }) {
  const { metrics, queue, clients, activity } = overview;

  return (
    <div className="space-y-6">
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <Stat value={metrics.clients} label="Client files" note="Across all stages" />
        <Stat
          value={metrics.pendingDocuments}
          label="Documents awaiting verification"
          note="In the analyst queue"
          tone={metrics.pendingDocuments ? "warning" : undefined}
        />
        <Stat value={metrics.inVerification} label="Packs in verification" note="With the analyst layer" />
        <Stat value={metrics.withCommittee} label="With credit committee" note={`${metrics.purged} pack(s) purged`} />
      </div>

      <div className="grid gap-6 lg:grid-cols-5">
        <div className="lg:col-span-3">
          <Panel
            label="Queue"
            title="Verification checkpoints"
            action={
              <Link to="/portal/verification" className="inline-flex items-center gap-1 text-xs font-medium text-[#127369] hover:underline">
                Open queue <ArrowRight className="h-3 w-3" />
              </Link>
            }
            bodyClassName="p-0"
          >
            {queue.length === 0 ? (
              <p className="px-5 py-8 text-center text-sm text-[#64748B]">Nothing awaiting verification.</p>
            ) : (
              <ul className="divide-y divide-[#E2E8F0]">
                {queue.slice(0, 6).map((doc) => {
                  const status = DOC_STATUS[doc.status] ?? DOC_STATUS.pending;
                  return (
                    <li key={doc.id} className="flex items-center justify-between gap-3 px-4 py-3 sm:px-5">
                      <div className="min-w-0">
                        <p className="truncate text-sm font-medium">{doc.title}</p>
                        <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#64748B]">
                          {doc.category} · {formatDate(doc.created_date)}
                        </p>
                      </div>
                      <StatusPill tone={status.tone}>{status.label}</StatusPill>
                    </li>
                  );
                })}
              </ul>
            )}
          </Panel>
        </div>

        <div className="space-y-6 lg:col-span-2">
          <Panel
            label="Pipeline"
            title="Client files"
            action={
              <Link to="/portal/clients" className="inline-flex items-center gap-1 text-xs font-medium text-[#127369] hover:underline">
                All <ArrowRight className="h-3 w-3" />
              </Link>
            }
          >
            {clients.length === 0 ? (
              <p className="py-4 text-sm text-[#64748B]">No client files yet.</p>
            ) : (
              <ul className="space-y-2.5">
                {clients.slice(0, 4).map((client) => {
                  const stage = STAGE[client.stage] ?? STAGE.onboarding;
                  return (
                    <li key={client.id}>
                      <Link
                        to="/portal/clients/$clientId"
                        params={{ clientId: client.id }}
                        className="flex items-center justify-between gap-2 rounded-md border border-[#E2E8F0] px-3 py-2.5 transition-colors hover:bg-slate-50"
                      >
                        <div className="min-w-0">
                          <p className="truncate text-sm font-medium">{client.company_name}</p>
                          <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#64748B]">
                            {client.doc_counts.total} doc(s) · {client.doc_counts.pending} pending
                          </p>
                        </div>
                        <StatusPill tone={stage.tone}>{stage.label}</StatusPill>
                      </Link>
                    </li>
                  );
                })}
              </ul>
            )}
          </Panel>

          <Panel label="Audit trail" title="Latest portal activity">
            <ActivityList items={activity.slice(0, 5)} />
          </Panel>
        </div>
      </div>
    </div>
  );
}