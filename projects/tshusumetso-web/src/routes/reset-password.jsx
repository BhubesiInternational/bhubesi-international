import { createFileRoute } from "@tanstack/react-router";
import { appHead } from "@/lib/appHead";
import { ResetPasswordPage } from "@/components/auth/ResetPasswordPage";

export const Route = createFileRoute("/reset-password")({
  ssr: false,
  head: () => appHead("Choose a new password"),
  component: ResetPasswordPage,
});