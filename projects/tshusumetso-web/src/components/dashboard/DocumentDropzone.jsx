import { useRef } from "react";
import { UploadCloud } from "lucide-react";
import { cn } from "@/lib/utils";

export default function DocumentDropzone({ onFiles, busy = false, disabled = false, hint }) {
  const inputRef = useRef(null);

  const handleChange = (event) => {
    const files = Array.from(event.target.files || []);
    if (files.length && onFiles) onFiles(files);
    event.target.value = "";
  };

  return (
    <div
      className={cn(
        "rounded-md border border-dashed border-[#1A3B63]/25 bg-[#F4F7FA] px-4 py-6 text-center",
        disabled && "opacity-60",
      )}
    >
      <UploadCloud className="mx-auto h-6 w-6 text-[#1A3B63]/50" aria-hidden="true" />
      <p className="mt-2 text-sm font-medium text-foreground">Drop due diligence documents here</p>
      <p className="mt-1 text-xs text-[#64748B]">{hint || "PDF, JPG or PNG · up to 25 MB per file"}</p>
      <input
        ref={inputRef}
        type="file"
        multiple
        className="hidden"
        onChange={handleChange}
        disabled={disabled || busy}
        accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.xlsx,.csv"
      />
      <button
        type="button"
        onClick={() => inputRef.current?.click()}
        disabled={disabled || busy}
        className="mt-3 inline-flex min-h-[40px] items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary/90 disabled:opacity-60"
      >
        {busy ? "Uploading…" : "Select documents"}
      </button>
    </div>
  );
}