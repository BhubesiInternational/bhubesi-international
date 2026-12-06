import { createFileRoute } from "@tanstack/react-router";
import { appHead } from "@/lib/appHead";
import { LoginPage } from "@/components/auth/LoginPage";

export const Route = createFileRoute("/login")({
  ssr: false,
  head: () => appHead("Sign in"),
  component: LoginPage,
});