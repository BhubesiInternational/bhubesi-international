import { useState } from "react";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { ExternalLink, Loader2, ShieldCheck } from "lucide-react";
import { toast } from "sonner";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { TextInput } from "@/components/portal/Field";
import { getDocumentUrl } from "@/lib/server-fns";
import { reviewDocument } from "@/lib/staff-fns";

export default function ReviewActions({ doc }) {
  const queryClient = useQueryClient();
  const [open, setOpen] = useState(false);
  const [status, setStatus] = useState(doc.status === "rejected" ? "rejected" : "verified");
  const [notes, setNotes] = useState(doc.review_notes || "");
  const [opening, setOpening] = useState(false);

  const refresh = async () => {
    await queryClient.invalidateQueries({ queryKey: ["staff-overview"] });
    await queryClient.invalidateQueries({ queryKey: ["client-file"] });
    await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
  };

  const review = useMutation({
    mutationFn: () => reviewDocument({ data: { documentId: doc.id, status, notes } }),
    onSuccess: async () => {
      toast.success(status === "verified" ? "Document verified" : "Query raised with the client");
      await refresh();
      setOpen(false);
    },
    onError: (error) => toast.error(error?.message || "Could not save the review"),
  });

  const openFile = async () => {
    setOpening(true);
    const tab = window.open("", "_blank");
    try {
      const { signed_url } = await getDocumentUrl({ data: { documentId: doc.id } });
      if (tab) tab.location.href = signed_url;
      else window.location.href = signed_url;
    } catch (error) {
      tab?.close();
      toast.error(error?.message || "Could not open the file");
    } finally {
      setOpening(false);
    }
  };

  return (
    <div className="flex items-center gap-1.5">
      <button
        type="button"
        onClick={openFile}
        disabled={opening}
        className="inline-flex h-9 items-center gap-1.5 rounded-md border border-[#E2E8F0] px-2.5 text-xs font-medium text-[#475569] transition-colors hover:bg-slate-50 disabled:opacity-50"
      >
        {opening ? <Loader2 className="h-3.5 w-3.5 animate-spin" /> : <ExternalLink className="h-3.5 w-3.5" />}
        Open
      </button>
      <button
        type="button"
        onClick={() => setOpen(true)}
        className="inline-flex h-9 items-center gap-1.5 rounded-md bg-[#1A3B63] px-2.5 text-xs font-medium text-white transition-colors hover:bg-[#15304f]"
      >
        <ShieldCheck className="h-3.5 w-3.5" /> Review
      </button>

      <Dialog open={open} onOpenChange={setOpen}>
        <DialogContent className="sm:max-w-md">
          <DialogHeader>
            <DialogTitle className="font-display tracking-wide">{doc.title}</DialogTitle>
            <DialogDescription>
              {doc.category} · uploaded {doc.uploaded_by_email || "by the client"}
            </DialogDescription>
          </DialogHeader>
          <div className="space-y-3">
            <div className="grid grid-cols-2 gap-2">
              <button
                type="button"
                onClick={() => setStatus("verified")}
                className={`min-h-[44px] rounded-md border text-sm font-medium transition-colors ${
                  status === "verified"
                    ? "border-[#127369] bg-[#127369]/10 text-[#0d5a52]"
                    : "border-[#E2E8F0] text-[#475569] hover:bg-slate-50"
                }`}
              >
                Verified
              </button>
              <button
                type="button"
                onClick={() => setStatus("rejected")}
                className={`min-h-[44px] rounded-md border text-sm font-medium transition-colors ${
                  status === "rejected"
                    ? "border-red-300 bg-red-50 text-red-700"
                    : "border-[#E2E8F0] text-[#475569] hover:bg-slate-50"
                }`}
              >
                Raise query
              </button>
            </div>
            <TextInput
              label={status === "rejected" ? "What must the client fix?" : "Review notes (optional)"}
              value={notes}
              onChange={(event) => setNotes(event.target.value)}
              textarea
              rows={3}
              placeholder={
                status === "rejected" ? "e.g. The certificate has expired — upload the current one." : ""
              }
            />
            <button
              type="button"
              onClick={() => review.mutate()}
              disabled={review.isPending}
              className="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-[#127369] px-4 text-sm font-medium text-white transition-colors hover:bg-[#0f6157] disabled:opacity-50"
            >
              {review.isPending && <Loader2 className="h-4 w-4 animate-spin" />} Save review
            </button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}