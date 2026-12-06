import { Circle } from "lucide-react";
import { formatDateTime } from "@/lib/format";

const ROLE_TONE = {
  client: "text-[#1A3B63]",
  credit_analyst: "text-[#7C3AED]",
  admin: "text-[#127369]",
};

export default function ActivityList({ items, emptyText }) {
  if (!items?.length) {
    return <p className="py-4 text-sm text-[#64748B]">{emptyText || "No activity recorded yet."}</p>;
  }
  return (
    <ul className="space-y-3">
      {items.map((item) => (
        <li key={item.id} className="flex gap-2.5">
          <Circle className="mt-1 h-2 w-2 shrink-0 fill-current text-[#CBD5E1]" aria-hidden="true" />
          <div className="min-w-0">
            <p className="text-xs leading-relaxed text-foreground">
              <span className={`font-medium ${ROLE_TONE[item.actor_role] || ""}`}>
                {item.actor_name || item.actor_email || "Portal"}
              </span>{" "}
              {item.action}
              {item.detail ? <span className="text-[#64748B]"> — {item.detail}</span> : null}
            </p>
            <p className="font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
              {formatDateTime(item.created_date)}
            </p>
          </div>
        </li>
      ))}
    </ul>
  );
}