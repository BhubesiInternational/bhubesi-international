import { createFileRoute } from "@tanstack/react-router";
import { appHead } from "@/lib/appHead";
import { MfaPage } from "@/components/auth/MfaPage";

export const Route = createFileRoute("/mfa")({
  ssr: false,
  head: () => appHead("Two-factor authentication"),
  component: MfaPage,
});