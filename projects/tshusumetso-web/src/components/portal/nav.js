import {
  LayoutDashboard,
  FileSignature,
  GitBranch,
  FolderUp,
  Gavel,
  ShieldCheck,
  Building2,
  UserCog,
  History,
  Inbox,
} from "lucide-react";

export const NAV = {
  client: [
    { to: "/portal", label: "Portal Overview", short: "Overview", icon: LayoutDashboard },
    { to: "/portal/onboarding", label: "Onboarding & NDA", short: "Onboarding", icon: FileSignature },
    { to: "/portal/gates", label: "Gate Framework", short: "Gates", icon: GitBranch },
    { to: "/portal/documents", label: "Verification & Uploads", short: "Uploads", icon: FolderUp },
    { to: "/portal/submission", label: "Credit Committee", short: "Committee", icon: Gavel },
  ],
  credit_analyst: [
    { to: "/portal", label: "Portal Overview", short: "Overview", icon: LayoutDashboard },
    { to: "/portal/inbox", label: "Website Inbox", short: "Inbox", icon: Inbox },
    { to: "/portal/verification", label: "Verification Queue", short: "Verify", icon: ShieldCheck },
    { to: "/portal/clients", label: "Client Files", short: "Clients", icon: Building2 },
    { to: "/portal/submission", label: "Credit Committee", short: "Committee", icon: Gavel },
  ],
  admin: [
    { to: "/portal", label: "Portal Overview", short: "Overview", icon: LayoutDashboard },
    { to: "/portal/inbox", label: "Website Inbox", short: "Inbox", icon: Inbox },
    { to: "/portal/clients", label: "Client Files", short: "Clients", icon: Building2 },
    { to: "/portal/verification", label: "Verification Queue", short: "Verify", icon: ShieldCheck },
    { to: "/portal/submission", label: "Credit Committee", short: "Committee", icon: Gavel },
    { to: "/portal/team", label: "Team & Access", short: "Team", icon: UserCog },
    { to: "/portal/activity", label: "Activity Log", short: "Activity", icon: History },
  ],
};

export function navFor(role) {
  return NAV[role] ?? NAV.client;
}

export function isNavActive(to, pathname) {
  if (to === "/portal") return pathname === "/portal" || pathname === "/portal/";
  return pathname === to || pathname.startsWith(`${to}/`);
}