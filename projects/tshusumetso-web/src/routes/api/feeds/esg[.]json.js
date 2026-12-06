import { createFileRoute } from "@tanstack/react-router";
import { buildEsg, cached, jsonResponse } from "@/lib/feeds.server";

// Public feed for the ESG advisory page's intelligence panel (replaces esg-data.php). No visitor data.
const esg = cached(buildEsg, 180);

export const Route = createFileRoute("/api/feeds/esg.json")({
  server: {
    handlers: {
      GET: async () => {
        try {
          return jsonResponse(await esg(), 180);
        } catch {
          return Response.json({ error: "unavailable" }, { status: 503, headers: { "Cache-Control": "no-store" } });
        }
      },
    },
  },
});
