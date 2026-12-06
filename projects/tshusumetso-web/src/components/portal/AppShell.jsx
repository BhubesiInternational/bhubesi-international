import { useState } from "react";
import { Link, useRouterState } from "@tanstack/react-router";
import { Building2, LogOut, Menu } from "lucide-react";
import { navFor, isNavActive } from "@/components/portal/nav";
import GateTrack from "@/components/portal/GateTrack";
import { ROLE_LABEL } from "@/lib/portalRoles";
import { useAuth } from "@/lib/AuthContext";
import { Drawer, DrawerContent, DrawerHeader, DrawerTitle } from "@/components/ui/drawer";
import { cn } from "@/lib/utils";

// The brand links back to the public website, which shares this app and domain.
function Brand({ dark = false }) {
  return (
    <Link to="/" className="block" aria-label="Tshusumetso website home">
      <p
        className={cn(
          "font-display text-[13px] leading-none tracking-[0.2em]",
          dark ? "text-white" : "text-primary",
        )}
      >
        TSHUSUMETSO
      </p>
      <p
        className={cn(
          "mt-1.5 font-mono text-[10px] uppercase tracking-[0.22em]",
          dark ? "text-white/50" : "text-[#64748B]",
        )}
      >
        Client portal
      </p>
    </Link>
  );
}

export default function AppShell({ role, user, clientName, gates, children }) {
  const items = navFor(role);
  const pathname = useRouterState({ select: (s) => s.location.pathname });
  const { logout } = useAuth();
  const [moreOpen, setMoreOpen] = useState(false);

  const primary = items.slice(0, 4);
  const overflow = items.slice(4);
  const initials = (user?.full_name || user?.email || "?")
    .split(" ")
    .map((p) => p[0])
    .join("")
    .slice(0, 2)
    .toUpperCase();

  return (
    <div className="min-h-screen bg-[#F4F7FA]">
      <aside className="fixed inset-y-0 left-0 z-40 hidden w-60 flex-col bg-primary lg:flex">
        <div className="border-b border-white/10 px-5 py-5">
          <Brand dark />
        </div>
        <nav className="flex-1 space-y-1 overflow-y-auto px-3 py-4">
          {items.map((item) => {
            const active = isNavActive(item.to, pathname);
            const Icon = item.icon;
            return (
              <Link
                key={item.to}
                to={item.to}
                className={cn(
                  "flex items-center gap-3 rounded-md px-3 py-2.5 text-sm transition-colors",
                  active
                    ? "bg-white/12 font-medium text-white shadow-[inset_2px_0_0_0_#127369]"
                    : "text-white/65 hover:bg-white/5 hover:text-white",
                )}
              >
                <Icon className="h-4 w-4 shrink-0" aria-hidden="true" />
                <span className="truncate">{item.label}</span>
              </Link>
            );
          })}
        </nav>
        <div className="border-t border-white/10 p-3">
          <div className="flex items-center gap-2.5 rounded-md px-2 py-2">
            <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 text-xs font-semibold text-white">
              {initials}
            </span>
            <div className="min-w-0 flex-1">
              <p className="truncate text-xs font-medium text-white">{user?.full_name || "Portal user"}</p>
              <p className="truncate font-mono text-[10px] uppercase tracking-[0.14em] text-white/50">
                {ROLE_LABEL[role] ?? "Client"}
              </p>
            </div>
            <button
              type="button"
              onClick={() => logout()}
              className="flex h-8 w-8 items-center justify-center rounded-md text-white/60 transition-colors hover:bg-white/10 hover:text-white"
              aria-label="Sign out"
            >
              <LogOut className="h-4 w-4" />
            </button>
          </div>
        </div>
      </aside>

      <div className="lg:pl-60">
        <header className="sticky top-0 z-30 border-b border-[#E2E8F0] bg-white/95 backdrop-blur">
          <div className="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
            <div className="min-w-0 lg:hidden">
              <Brand />
            </div>
            <div className="hidden min-w-0 lg:block">
              <p className="font-mono text-[10px] uppercase tracking-[0.16em] text-[#64748B]">
                Reg 2024/704201/07
              </p>
              <p className="truncate text-xs text-foreground/70">
                Suite 5, Kopano on Empire, 30 Wellington Rd, Parktown, 2193
              </p>
            </div>

            <div className="hidden flex-1 justify-center md:flex">
              <GateTrack gates={gates} compact />
            </div>

            <div className="ml-auto flex items-center gap-2 sm:gap-3">
              {clientName && (
                <div className="hidden items-center gap-2 rounded-md border border-[#E2E8F0] bg-white px-2.5 py-1.5 sm:flex">
                  <Building2 className="h-3.5 w-3.5 text-[#127369]" aria-hidden="true" />
                  <span className="max-w-[190px] truncate text-xs font-medium text-foreground">
                    {clientName}
                  </span>
                </div>
              )}
              <span className="rounded-full border border-[#127369]/30 bg-[#127369]/8 px-2.5 py-1 text-xs font-medium text-[#0d5a52]">
                {ROLE_LABEL[role] ?? "Client"}
              </span>
            </div>
          </div>
          <div className="border-t border-[#E2E8F0] px-4 py-2 md:hidden">
            <GateTrack gates={gates} compact />
          </div>
        </header>

        <main className="mx-auto w-full max-w-[1400px] px-4 py-6 pb-28 sm:px-6 lg:px-8 lg:py-8 lg:pb-12">
          {children}
        </main>
      </div>

      <nav className="fixed inset-x-0 bottom-0 z-40 border-t border-[#E2E8F0] bg-white lg:hidden">
        <div className="flex items-stretch">
          {primary.map((item) => {
            const active = isNavActive(item.to, pathname);
            const Icon = item.icon;
            return (
              <Link
                key={item.to}
                to={item.to}
                className={cn(
                  "flex min-h-[56px] flex-1 flex-col items-center justify-center gap-1 px-1 py-2 text-xs",
                  active ? "text-[#127369]" : "text-[#64748B]",
                )}
              >
                <Icon className="h-5 w-5" aria-hidden="true" />
                <span className="truncate">{item.short}</span>
              </Link>
            );
          })}
          {overflow.length > 0 && (
            <button
              type="button"
              onClick={() => setMoreOpen(true)}
              className="flex min-h-[56px] flex-1 flex-col items-center justify-center gap-1 px-1 py-2 text-xs text-[#64748B]"
            >
              <Menu className="h-5 w-5" aria-hidden="true" />
              <span>More</span>
            </button>
          )}
        </div>
      </nav>

      <Drawer open={moreOpen} onOpenChange={setMoreOpen}>
        <DrawerContent>
          <DrawerHeader>
            <DrawerTitle className="font-display text-base tracking-wide">All sections</DrawerTitle>
          </DrawerHeader>
          <div className="space-y-1 px-4 pb-8">
            {items.map((item) => {
              const Icon = item.icon;
              return (
                <Link
                  key={item.to}
                  to={item.to}
                  onClick={() => setMoreOpen(false)}
                  className="flex items-center gap-3 rounded-md px-3 py-3 text-sm text-foreground hover:bg-slate-50"
                >
                  <Icon className="h-4 w-4 text-[#127369]" aria-hidden="true" />
                  {item.label}
                </Link>
              );
            })}
            <button
              type="button"
              onClick={() => logout()}
              className="mt-2 flex w-full items-center gap-3 rounded-md px-3 py-3 text-sm text-red-600 hover:bg-red-50"
            >
              <LogOut className="h-4 w-4" aria-hidden="true" />
              Sign out
            </button>
          </div>
        </DrawerContent>
      </Drawer>
    </div>
  );
}