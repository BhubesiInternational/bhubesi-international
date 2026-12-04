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
} from "lucide-react";

export const NAV = {
  client: [
    { to: "/", label: "Portal Overview", short: "Overview", icon: LayoutDashboard },
    { to: "/onboarding", label: "Onboarding & NDA", short: "Onboarding", icon: FileSignature },
    { to: "/gates", label: "Gate Framework", short: "Gates", icon: GitBranch },
    { to: "/documents", label: "Verification & Uploads", short: "Uploads", icon: FolderUp },
    { to: "/submission", label: "Credit Committee", short: "Committee", icon: Gavel },
  ],
  credit_analyst: [
    { to: "/", label: "Portal Overview", short: "Overview", icon: LayoutDashboard },
    { to: "/verification", label: "Verification Queue", short: "Verify", icon: ShieldCheck },
    { to: "/clients", label: "Client Files", short: "Clients", icon: Building2 },
    { to: "/submission", label: "Credit Committee", short: "Committee", icon: Gavel },
  ],
  admin: [
    { to: "/", label: "Portal Overview", short: "Overview", icon: LayoutDashboard },
    { to: "/clients", label: "Client Files", short: "Clients", icon: Building2 },
    { to: "/verification", label: "Verification Queue", short: "Verify", icon: ShieldCheck },
    { to: "/submission", label: "Credit Committee", short: "Committee", icon: Gavel },
    { to: "/team", label: "Team & Access", short: "Team", icon: UserCog },
    { to: "/activity", label: "Activity Log", short: "Activity", icon: History },
  ],
};

export function navFor(role) {
  return NAV[role] ?? NAV.client;
}

export function isNavActive(to, pathname) {
  if (to === "/") return pathname === "/";
  return pathname === to || pathname.startsWith(`${to}/`);
}