export default function LoadingBlock({ label = "Loading…" }) {
  return (
    <div className="rounded-lg border border-[#E2E8F0] bg-white px-5 py-12 text-center">
      <div className="mx-auto h-6 w-6 animate-spin rounded-full border-2 border-[#E2E8F0] border-t-[#127369]" />
      <p className="mt-3 text-sm text-[#64748B]">{label}</p>
    </div>
  );
}