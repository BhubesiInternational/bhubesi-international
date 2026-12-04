import { Lock } from "lucide-react";

export default function Notice({ title, children }) {
  return (
    <div className="rounded-lg border border-[#E2E8F0] bg-white px-6 py-12 text-center">
      <Lock className="mx-auto h-6 w-6 text-[#94A3B8]" aria-hidden="true" />
      <h2 className="mt-3 font-display text-lg text-primary">{title}</h2>
      <p className="mx-auto mt-2 max-w-md text-sm text-[#64748B]">{children}</p>
    </div>
  );
}