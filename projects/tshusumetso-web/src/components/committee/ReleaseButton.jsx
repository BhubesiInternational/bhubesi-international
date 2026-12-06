import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Loader2, ShieldAlert } from "lucide-react";
import { toast } from "sonner";
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from "@/components/ui/alert-dialog";
import { releaseToCommittee } from "@/lib/staff-fns";

export default function ReleaseButton({ client, disabled, disabledReason }) {
  const queryClient = useQueryClient();

  const mutation = useMutation({
    mutationFn: () => releaseToCommittee({ data: { clientId: client.id } }),
    onSuccess: async (result) => {
      toast.success(`Released to credit committee · ${result.purged} document(s) purged`);
      await queryClient.invalidateQueries({ queryKey: ["staff-overview"] });
      await queryClient.invalidateQueries({ queryKey: ["client-file"] });
      await queryClient.invalidateQueries({ queryKey: ["portal-context"] });
    },
    onError: (error) => toast.error(error?.message || "Could not release the pack"),
  });

  return (
    <AlertDialog>
      <AlertDialogTrigger asChild>
        <button
          type="button"
          disabled={disabled}
          className="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-[#127369] px-4 text-sm font-medium text-white transition-colors hover:bg-[#0f6157] disabled:cursor-not-allowed disabled:bg-slate-300"
        >
          <ShieldAlert className="h-4 w-4" />
          Release to credit committee
        </button>
      </AlertDialogTrigger>
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle className="font-display tracking-wide">
            Release and purge this pack?
          </AlertDialogTitle>
          <AlertDialogDescription>
            The verified pack for {client.company_name} goes to the credit committee and every uploaded
            document is purged from the portal at the same moment. This cannot be undone.
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Cancel</AlertDialogCancel>
          <AlertDialogAction
            onClick={() => mutation.mutate()}
            className="bg-[#127369] text-white hover:bg-[#0f6157]"
          >
            {mutation.isPending && <Loader2 className="mr-2 h-4 w-4 animate-spin" />}
            Release and purge
          </AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
      {disabled && disabledReason && (
        <p className="mt-2 text-xs text-[#64748B]">{disabledReason}</p>
      )}
    </AlertDialog>
  );
}