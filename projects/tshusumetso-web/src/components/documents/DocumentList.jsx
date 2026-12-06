import { FileText } from "lucide-react";
import StatusPill, { DOC_STATUS } from "@/components/portal/StatusPill";
import { formatDate } from "@/lib/format";

export default function DocumentList({ documents, emptyText, renderActions }) {
  if (!documents?.length) {
    return (
      <p className="rounded-md border border-dashed border-[#CBD5E1] bg-[#F4F7FA] px-4 py-6 text-center text-sm text-[#64748B]">
        {emptyText || "No documents yet."}
      </p>
    );
  }

  return (
    <ul className="divide-y divide-[#E2E8F0]">
      {documents.map((doc) => {
        const status = DOC_STATUS[doc.status] ?? DOC_STATUS.pending;
        return (
          <li key={doc.id} className="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div className="flex min-w-0 items-start gap-2.5">
              <FileText className="mt-0.5 h-4 w-4 shrink-0 text-[#94A3B8]" aria-hidden="true" />
              <div className="min-w-0">
                <p className="truncate text-sm font-medium">{doc.title}</p>
                <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#64748B]">
                  {doc.category} · {formatDate(doc.created_date)}
                </p>
                {doc.review_notes && (
                  <p className="mt-1 text-xs text-[#9a5403]">Query: {doc.review_notes}</p>
                )}
              </div>
            </div>
            <div className="flex shrink-0 items-center gap-2 pl-6 sm:pl-0">
              <StatusPill tone={status.tone}>{status.label}</StatusPill>
              {renderActions?.(doc)}
            </div>
          </li>
        );
      })}
    </ul>
  );
}