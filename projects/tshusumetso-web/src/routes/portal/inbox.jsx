import { createFileRoute } from "@tanstack/react-router";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { useState } from "react";
import { toast } from "sonner";
import { useAuth } from "@/lib/AuthContext";
import { resolvePortalRole } from "@/lib/portalRoles";
import AppShell from "@/components/portal/AppShell";
import PageHeader from "@/components/portal/PageHeader";
import Panel from "@/components/portal/Panel";
import LoadingBlock from "@/components/portal/LoadingBlock";
import ErrorBlock from "@/components/portal/ErrorBlock";
import Notice from "@/components/portal/Notice";
import { Button } from "@/components/ui/button";
import { getWebInbox, updateWebInboxItem } from "@/lib/site-fns";
import { cn } from "@/lib/utils";

// Staff inbox: everything the public website's forms receive (contact enquiries and onboarding requests). This is
// where staff see new submissions; the free Base44 plan cannot email them to non-members, so check it daily.
export const Route = createFileRoute("/portal/inbox")({
  head: () => ({ meta: [{ title: "Website Inbox | Tshusumetso" }] }),
  component: InboxPage,
});

const STATUS = {
  WebEnquiry: [
    ["new", "New"],
    ["in_progress", "In progress"],
    ["closed", "Closed"],
  ],
  OnboardingRequest: [
    ["new", "New"],
    ["reviewing", "Reviewing"],
    ["invited", "Invited to portal"],
    ["declined", "Declined"],
  ],
};

const TONE = {
  new: "bg-amber-100 text-amber-900",
  in_progress: "bg-sky-100 text-sky-900",
  reviewing: "bg-sky-100 text-sky-900",
  invited: "bg-emerald-100 text-emerald-900",
  closed: "bg-slate-100 text-slate-700",
  declined: "bg-slate-100 text-slate-700",
};

const when = (iso) =>
  iso
    ? new Date(iso).toLocaleString("en-ZA", {
        timeZone: "Africa/Johannesburg",
        day: "numeric",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
      })
    : "";

function InboxPage() {
  const { user } = useAuth();
  const role = resolvePortalRole(user);
  const isStaff = role === "admin" || role === "credit_analyst";
  const [tab, setTab] = useState("OnboardingRequest");
  const [showClosed, setShowClosed] = useState(false);
  const inbox = useQuery({ queryKey: ["web-inbox"], queryFn: () => getWebInbox(), enabled: isStaff, refetchInterval: 60_000 });

  const rows = tab === "WebEnquiry" ? (inbox.data?.enquiries ?? []) : (inbox.data?.onboarding ?? []);
  const open = (r) => r.status !== "closed" && r.status !== "declined";
  const visible = showClosed ? rows : rows.filter(open);
  const newCount = (list) => (list ?? []).filter((r) => r.status === "new").length;

  return (
    <AppShell role={role} user={user}>
      <div className="space-y-6">
        <PageHeader
          eyebrow="Staff"
          title="Website inbox"
          description="Onboarding requests and enquiries sent through tshusumetso.com. Review each one, record what you did, and invite confirmed clients to the portal."
        />
        {!isStaff ? (
          <Notice title="Staff only">The website inbox is available to Tshusumetso staff.</Notice>
        ) : inbox.isLoading ? (
          <LoadingBlock label="Loading the inbox…" />
        ) : inbox.data ? (
          <>
            <div className="flex flex-wrap items-center gap-2" role="tablist" aria-label="Inbox">
              {[
                ["OnboardingRequest", "Onboarding requests", newCount(inbox.data.onboarding)],
                ["WebEnquiry", "Enquiries", newCount(inbox.data.enquiries)],
              ].map(([key, label, count]) => (
                <button
                  key={key}
                  type="button"
                  role="tab"
                  aria-selected={tab === key}
                  onClick={() => setTab(key)}
                  className={cn(
                    "rounded-md border px-3 py-1.5 text-sm font-medium",
                    tab === key
                      ? "border-primary bg-primary text-primary-foreground"
                      : "border-[#E2E8F0] bg-white text-slate-700 hover:bg-slate-50",
                  )}
                >
                  {label}
                  {count > 0 && <span className="ml-2 rounded-full bg-amber-400 px-1.5 text-xs text-slate-900">{count} new</span>}
                </button>
              ))}
              <label className="ml-auto flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" checked={showClosed} onChange={(e) => setShowClosed(e.target.checked)} />
                Show closed and declined
              </label>
            </div>
            <Panel label={`${visible.length} item(s)`} title={tab === "WebEnquiry" ? "Contact enquiries" : "Onboarding requests"}>
              {visible.length === 0 ? (
                <p className="text-sm text-slate-600">Nothing here right now.</p>
              ) : (
                <ul className="space-y-3">
                  {visible.map((row) => (
                    <InboxItem key={row.id} kind={tab} row={row} />
                  ))}
                </ul>
              )}
            </Panel>
          </>
        ) : (
          <ErrorBlock error={inbox.error} />
        )}
      </div>
    </AppShell>
  );
}

function InboxItem({ kind, row }) {
  const queryClient = useQueryClient();
  const [status, setStatus] = useState(row.status || "new");
  const [notes, setNotes] = useState(row.staff_notes || "");
  const save = useMutation({
    mutationFn: () => updateWebInboxItem({ data: { kind, id: row.id, status, staff_notes: notes } }),
    onSuccess: async () => {
      toast.success("Saved");
      await queryClient.invalidateQueries({ queryKey: ["web-inbox"] });
    },
    onError: (error) => toast.error(error?.message || "Could not save"),
  });
  const isOnboarding = kind === "OnboardingRequest";
  const title = isOnboarding ? row.legal_name : row.name;
  const sub = isOnboarding ? `${row.project_name} · ${row.sector}` : row.organisation;
  const handler = isOnboarding ? row.reviewed_by_email : row.handled_by_email;

  return (
    <li className="rounded-md border border-[#E2E8F0]">
      <details>
        <summary className="flex cursor-pointer flex-wrap items-center gap-x-3 gap-y-1 px-4 py-3">
          <span className={cn("rounded px-2 py-0.5 text-xs font-medium", TONE[row.status] || TONE.new)}>
            {STATUS[kind].find(([k]) => k === row.status)?.[1] || "New"}
          </span>
          <b className="text-sm text-slate-900">{title}</b>
          {sub && <span className="text-sm text-slate-600">{sub}</span>}
          <span className="ml-auto font-mono text-[11px] text-slate-500">
            {row.reference} · {when(row.created_date)}
          </span>
        </summary>
        <div className="space-y-4 border-t border-[#E2E8F0] px-4 py-4 text-sm">
          {isOnboarding ? <OnboardingDetails row={row} /> : <EnquiryDetails row={row} />}
          <div className="grid gap-3 sm:grid-cols-[200px_1fr]">
            <label className="space-y-1">
              <span className="block text-xs font-medium text-slate-600">Status</span>
              <select
                className="w-full rounded-md border border-[#E2E8F0] bg-white px-2 py-1.5"
                value={status}
                onChange={(e) => setStatus(e.target.value)}
              >
                {STATUS[kind].map(([k, label]) => (
                  <option key={k} value={k}>
                    {label}
                  </option>
                ))}
              </select>
            </label>
            <label className="space-y-1">
              <span className="block text-xs font-medium text-slate-600">Staff notes (not shown to the client)</span>
              <textarea
                className="min-h-[72px] w-full rounded-md border border-[#E2E8F0] px-2 py-1.5"
                maxLength={4000}
                value={notes}
                onChange={(e) => setNotes(e.target.value)}
              />
            </label>
          </div>
          <div className="flex flex-wrap items-center gap-3">
            <Button size="sm" onClick={() => save.mutate()} disabled={save.isPending}>
              {save.isPending ? "Saving…" : "Save"}
            </Button>
            {handler && <span className="text-xs text-slate-500">Last handled by {handler}</span>}
          </div>
        </div>
      </details>
    </li>
  );
}

function Field({ label, children }) {
  if (children === undefined || children === null || children === "" || (Array.isArray(children) && !children.length)) return null;
  return (
    <div className="min-w-0">
      <dt className="text-xs font-medium text-slate-500">{label}</dt>
      <dd className="break-words text-slate-900">{Array.isArray(children) ? children.join(", ") : children}</dd>
    </div>
  );
}

function EnquiryDetails({ row }) {
  return (
    <dl className="grid gap-3 sm:grid-cols-2">
      <Field label="Email">
        <a className="text-primary underline" href={`mailto:${row.email}`}>
          {row.email}
        </a>
      </Field>
      <Field label="Organisation">{row.organisation}</Field>
      <Field label="Sent from">{row.source_page}</Field>
      <div className="sm:col-span-2">
        <Field label="Message">
          <span className="whitespace-pre-wrap">{row.message}</span>
        </Field>
      </div>
    </dl>
  );
}

function OnboardingDetails({ row }) {
  return (
    <dl className="grid gap-3 sm:grid-cols-3">
      <Field label="Entity type">{row.entity_type}</Field>
      <Field label="Trading name">{row.trading_name}</Field>
      <Field label="Registration number">{row.reg_number}</Field>
      <Field label="VAT number">{row.vat_number}</Field>
      <Field label="Contact person">
        {row.contact_person}
        {row.position ? `, ${row.position}` : ""}
      </Field>
      <Field label="Email">
        <a className="text-primary underline" href={`mailto:${row.email}`}>
          {row.email}
        </a>
      </Field>
      <Field label="Mobile">{row.mobile}</Field>
      <Field label="Website">{row.website_url}</Field>
      <Field label="Physical address">{row.physical_address}</Field>
      <Field label="Postal address">{row.postal_address}</Field>
      <Field label="Industry">{row.industry}</Field>
      <Field label="Referred by">{row.referred_by}</Field>
      <Field label="Services">{row.services}</Field>
      <Field label="Sector">{row.sector_other ? `${row.sector} (${row.sector_other})` : row.sector}</Field>
      <Field label="Project stage">{row.project_stage}</Field>
      <Field label="Funding sought">{row.funding_amount ? `${row.funding_currency} ${row.funding_amount}` : ""}</Field>
      <Field label="Countries">{[...(row.countries || []), row.country_other].filter(Boolean)}</Field>
      <Field label="Funders approached">{row.funders}</Field>
      <Field label="Timeline">{row.timeline}</Field>
      <Field label="Documents ready">{row.docs_ready}</Field>
      <Field label="Signed">{[row.signature_name, row.signed_date].filter(Boolean).join(" · ")}</Field>
      <div className="sm:col-span-3">
        <Field label="Project summary">
          <span className="whitespace-pre-wrap">{row.summary}</span>
        </Field>
      </div>
    </dl>
  );
}
