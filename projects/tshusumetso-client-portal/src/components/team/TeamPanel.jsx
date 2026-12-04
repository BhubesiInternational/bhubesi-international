import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Loader2, UserPlus } from "lucide-react";
import { toast } from "sonner";
import StatusPill from "@/components/portal/StatusPill";
import { SelectInput, TextInput } from "@/components/portal/Field";
import { inviteMember, setPortalRole } from "@/lib/staff-fns";

const ROLE_OPTIONS = [
  { value: "", label: "Client" },
  { value: "credit_analyst", label: "Credit analyst" },
];

function MemberRow({ member }) {
  const queryClient = useQueryClient();
  const [role, setRole] = useState(member.portal_role || "");
  const isAdmin = member.role === "admin";

  const mutation = useMutation({
    mutationFn: (next) => setPortalRole({ data: { email: member.email, portalRole: next } }),
    onSuccess: async () => {
      toast.success("Access updated");
      await queryClient.invalidateQueries({ queryKey: ["team"] });
    },
    onError: (error) => toast.error(error?.message || "Could not update access"),
  });

  return (
    <li className="flex flex-wrap items-center justify-between gap-3 py-3">
      <div className="min-w-0">
        <p className="truncate text-sm font-medium">{member.full_name || member.email}</p>
        <p className="truncate font-mono text-[10px] uppercase tracking-[0.1em] text-[#94A3B8]">
          {member.email}
        </p>
      </div>
      {isAdmin ? (
        <StatusPill tone="info">Administrator · full access</StatusPill>
      ) : (
        <div className="flex items-center gap-2">
          <select
            value={role}
            onChange={(event) => {
              setRole(event.target.value);
              mutation.mutate(event.target.value);
            }}
            className="min-h-[40px] rounded-md border border-[#CBD5E1] bg-white px-2.5 text-[16px] outline-none focus:border-[#127369] sm:text-sm"
          >
            {ROLE_OPTIONS.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
          {mutation.isPending && <Loader2 className="h-4 w-4 animate-spin text-[#127369]" />}
        </div>
      )}
    </li>
  );
}

export default function TeamPanel({ members }) {
  const queryClient = useQueryClient();
  const [email, setEmail] = useState("");
  const [role, setRole] = useState("credit_analyst");

  const invite = useMutation({
    mutationFn: () => inviteMember({ data: { email, portalRole: role } }),
    onSuccess: async (result) => {
      toast.success(
        result.roleAssigned
          ? "Invitation sent and analyst access granted"
          : "Invitation sent — set their access once they join",
      );
      setEmail("");
      await queryClient.invalidateQueries({ queryKey: ["team"] });
    },
    onError: (error) => toast.error(error?.message || "Could not send the invitation"),
  });

  return (
    <div className="space-y-6">
      <div className="rounded-md border border-[#E2E8F0] p-4">
        <p className="label-mono mb-3 text-[10px]">Invite someone to the portal</p>
        <div className="grid gap-3 sm:grid-cols-[1fr_180px_auto] sm:items-end">
          <TextInput
            label="Email address"
            type="email"
            value={email}
            onChange={(event) => setEmail(event.target.value)}
            placeholder="analyst@tshusumetso.co.za"
          />
          <SelectInput
            label="Portal layer"
            value={role}
            onChange={(event) => setRole(event.target.value)}
            options={ROLE_OPTIONS}
          />
          <button
            type="button"
            onClick={() => invite.mutate()}
            disabled={invite.isPending || !email.includes("@")}
            className="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary/90 disabled:opacity-50"
          >
            {invite.isPending ? <Loader2 className="h-4 w-4 animate-spin" /> : <UserPlus className="h-4 w-4" />}
            Invite
          </button>
        </div>
      </div>

      <ul className="divide-y divide-[#E2E8F0]">
        {members.map((member) => (
          <MemberRow key={member.id} member={member} />
        ))}
      </ul>
    </div>
  );
}