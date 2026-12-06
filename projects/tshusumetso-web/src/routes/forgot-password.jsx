import { createFileRoute } from "@tanstack/react-router";
import { appHead } from "@/lib/appHead";
import { ForgotPasswordPage } from "@/components/auth/ForgotPasswordPage";

export const Route = createFileRoute("/forgot-password")({
  ssr: false,
  head: () => appHead("Reset your password"),
  component: ForgotPasswordPage,
});