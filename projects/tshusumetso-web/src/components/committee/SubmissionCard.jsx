import StatusPill from "@/components/portal/StatusPill";
import { formatDate, formatDateTime } from "@/lib/format";

const STATUS = {
  submitted: { tone: "info", label: "With committee" },
  in_review: { tone: "warning", label: "In review" },
  approved: { tone: "success", label: "Approved" },
  declined: { tone: "danger", label: "Declined" },
  referred: { tone: "neutral", label: "Referred back" },
};

export default function SubmissionCard({ submission, showClient = false }) {
  if (!submission) return null;
  const status = STATUS[submission.status] ?? STATUS.submitted;

  return (
    <div className="rounded-md border border-[#E2E8F0] p-4">
      <div className="flex flex-wrap items-start justify-between gap-2">
        <div className="min-w-0">
          <p className="font-mono text-xs uppercase tracking-[0.14em] text-[#127369]">{submission.reference}</p>
          <p className="mt-0.5 text-sm font-semibold text-foreground">
            {showClient ? submission.company_name || "Client pack" : `${submission.documents_count} document(s) released`}
          </p>
          <p className="font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
            Released {formatDateTime(submission.submitted_date)}
          </p>
        </div>
        <StatusPill tone={status.tone}>{status.label}</StatusPill>
      </div>

      {submission.documents_summary?.length > 0 && (
        <ul className="mt-3 flex flex-wrap gap-1.5">
          {submission.documents_summary.map((doc, index) => (
            <li
              key={`${doc.title}-${index}`}
              className="rounded-full bg-[#F4F7FA] px-2 py-1 font-mono text-[10px] uppercase tracking-[0.08em] text-[#475569]"
            >
              {doc.title}
            </li>
          ))}
        </ul>
      )}

      <div className="mt-3 rounded-md bg-gradient-to-r from-red-50 to-amber-50 px-3 py-2 text-xs text-[#7c4a06]">
        {submission.purge_status === "complete"
          ? `Uploads purged on ${formatDate(submission.purge_date)} · ${submission.purge_summary}`
          : "Purge pending"}
      </div>

      {submission.decision_notes && (
        <p className="mt-3 text-xs leading-relaxed text-[#475569]">
          <span className="font-medium">Committee note:</span> {submission.decision_notes}
        </p>
      )}
      {submission.decided_date && (
        <p className="mt-1 font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
          Decided {formatDateTime(submission.decided_date)} by {submission.decided_by_email}
        </p>
      )}
    </div>
  );
}