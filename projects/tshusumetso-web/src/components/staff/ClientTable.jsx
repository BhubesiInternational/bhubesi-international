import { Link } from "@tanstack/react-router";
import { ChevronRight } from "lucide-react";
import StatusPill, { STAGE } from "@/components/portal/StatusPill";
import { formatDate } from "@/lib/format";

export default function ClientTable({ clients }) {
  if (!clients?.length) {
    return (
      <p className="px-5 py-10 text-center text-sm text-[#64748B]">
        No client files yet. They appear here as soon as a client signs in.
      </p>
    );
  }

  return (
    <div className="overflow-x-auto">
      <table className="w-full min-w-[720px] text-left text-sm">
        <thead className="bg-[#F4F7FA]">
          <tr>
            {["Client", "Registration", "Stage", "Documents", "Pack"].map((heading) => (
              <th
                key={heading}
                className="whitespace-nowrap px-4 py-2.5 font-mono text-[10px] uppercase tracking-[0.1em] text-[#64748B]"
              >
                {heading}
              </th>
            ))}
            <th className="w-10 px-4 py-2.5" />
          </tr>
        </thead>
        <tbody className="divide-y divide-[#E2E8F0]">
          {clients.map((client) => {
            const stage = STAGE[client.stage] ?? STAGE.onboarding;
            return (
              <tr key={client.id} className="hover:bg-slate-50/70">
                <td className="px-4 py-3">
                  <p className="font-medium text-foreground">{client.company_name}</p>
                  <p className="font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
                    {client.client_user_email || "no login linked"}
                  </p>
                </td>
                <td className="whitespace-nowrap px-4 py-3 font-mono text-xs text-[#475569]">
                  {client.registration_number || "—"}
                </td>
                <td className="px-4 py-3">
                  <StatusPill tone={stage.tone}>{stage.label}</StatusPill>
                </td>
                <td className="whitespace-nowrap px-4 py-3 text-xs text-[#475569]">
                  {client.doc_counts.verified} verified · {client.doc_counts.pending} pending
                  {client.doc_counts.rejected > 0 ? ` · ${client.doc_counts.rejected} queried` : ""}
                </td>
                <td className="whitespace-nowrap px-4 py-3 text-xs text-[#475569]">
                  {client.submission
                    ? `${client.submission.reference} · ${formatDate(client.submission.submitted_date)}`
                    : "—"}
                </td>
                <td className="px-4 py-3 text-right">
                  <Link
                    to="/portal/clients/$clientId"
                    params={{ clientId: client.id }}
                    className="inline-flex h-9 w-9 items-center justify-center rounded-md text-[#127369] transition-colors hover:bg-[#127369]/10"
                    aria-label={`Open ${client.company_name}`}
                  >
                    <ChevronRight className="h-4 w-4" />
                  </Link>
                </td>
              </tr>
            );
          })}
        </tbody>
      </table>
    </div>
  );
}