import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Loader2, ShieldCheck } from "lucide-react";
import { toast } from "sonner";
import PurgeNotice from "@/components/portal/PurgeNotice";
import { SelectInput } from "@/components/portal/Field";
import { base44 } from "@/api/base44Client";
import { registerDocument } from "@/lib/server-fns";

const CATEGORIES = [
  "Company registration",
  "Tax",
  "B-BBEE",
  "Financials",
  "Ownership",
  "Project evidence",
  "Insurance",
  "Other",
];

export default function UploadPanel({ clientId, disabled, onUploaded }) {
  const queryClient = useQueryClient();
  const [category, setCategory] = useState("Financials");
  const [busy, setBusy] = useState(false);

  const mutation = useMutation({
    mutationFn: (payload) => registerDocument({ data: payload }),
  });

  const handleFiles = async (files) => {
    if (!files?.length) return;
    setBusy(true);
    try {
      for (const file of files) {
        const { file_uri } = await base44.integrations.Core.UploadPrivateFile({ file });
        await mutation.mutateAsync({
          clientId,
          title: file.name.replace(/\.[^.]+$/, "").slice(0, 200),
          category,
          fileUri: file_uri,
          fileName: file.name,
          fileSize: file.size,
        });
      }
      toast.success(files.length === 1 ? "Document uploaded" : `${files.length} documents uploaded`);
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
      await queryClient.invalidateQueries({ queryKey: ["client-file"] });
      await queryClient.invalidateQueries({ queryKey: ["staff-overview"] });
      onUploaded?.();
    } catch (error) {
      toast.error(error?.message || "Upload failed");
    } finally {
      setBusy(false);
    }
  };

  return (
    <div className="space-y-4">
      <PurgeNotice />
      <SelectInput
        label="Document type"
        value={category}
        onChange={(event) => setCategory(event.target.value)}
        options={CATEGORIES.map((c) => ({ value: c, label: c }))}
        hint="Applies to every file you select next."
        disabled={disabled || busy}
      />
      <label
        className={`block cursor-pointer rounded-md border border-dashed border-[#1A3B63]/25 bg-[#F4F7FA] px-4 py-7 text-center transition-colors hover:bg-[#eef3f8] ${
          disabled || busy ? "pointer-events-none opacity-60" : ""
        }`}
      >
        <input
          type="file"
          multiple
          className="hidden"
          disabled={disabled || busy}
          accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.xlsx,.csv"
          onChange={(event) => {
            handleFiles(Array.from(event.target.files || []));
            event.target.value = "";
          }}
        />
        {busy ? (
          <Loader2 className="mx-auto h-6 w-6 animate-spin text-[#127369]" />
        ) : (
          <ShieldCheck className="mx-auto h-6 w-6 text-[#1A3B63]/50" />
        )}
        <p className="mt-2 text-sm font-medium text-foreground">
          {busy ? "Uploading securely…" : "Select documents to upload"}
        </p>
        <p className="mt-1 text-xs text-[#64748B]">PDF, JPG, PNG, Word or Excel · stored privately</p>
      </label>
    </div>
  );
}