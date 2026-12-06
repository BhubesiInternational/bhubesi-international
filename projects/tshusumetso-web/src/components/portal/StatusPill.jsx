import { cn } from "@/lib/utils";

const TONES = {
  neutral: "bg-slate-100 text-[#475569] ring-slate-200",
  success: "bg-[#127369]/10 text-[#0d5a52] ring-[#127369]/25",
  warning: "bg-[#D97706]/10 text-[#9a5403] ring-[#D97706]/25",
  danger: "bg-red-50 text-red-700 ring-red-200",
  info: "bg-[#1A3B63]/8 text-[#1A3B63] ring-[#1A3B63]/20",
};

export default function StatusPill({ tone = "neutral", children, className }) {
  return (
    <span
      className={cn(
        "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset whitespace-nowrap",
        TONES[tone] ?? TONES.neutral,
        className,
      )}
    >
      {children}
    </span>
  );
}

export const DOC_STATUS = {
  pending: { tone: "warning", label: "Awaiting verification" },
  verified: { tone: "success", label: "Verified" },
  rejected: { tone: "danger", label: "Query raised" },
};

export const STAGE = {
  onboarding: { tone: "info", label: "Onboarding" },
  verification: { tone: "warning", label: "In verification" },
  committee: { tone: "info", label: "With credit committee" },
  approved: { tone: "success", label: "Approved" },
  declined: { tone: "danger", label: "Declined" },
};