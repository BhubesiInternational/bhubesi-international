import { createFileRoute } from "@tanstack/react-router";
import { AuthGateError, requireSignedIn } from "@/components/auth/AuthGate";
import { appHead } from "@/lib/appHead";

export const Route = createFileRoute("/portal")({
  ssr: false,
  head: () => appHead("Client portal"),
  beforeLoad: requireSignedIn,
  errorComponent: AuthGateError,
});