import { createFileRoute } from "@tanstack/react-router";
import { appHead } from "@/lib/appHead";
import { RegisterPage } from "@/components/auth/RegisterPage";

export const Route = createFileRoute("/register")({
  ssr: false,
  head: () => appHead("Create your account"),
  component: RegisterPage,
});