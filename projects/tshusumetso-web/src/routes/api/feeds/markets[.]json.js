import { createFileRoute } from "@tanstack/react-router";
import { buildMarkets, cached, jsonResponse } from "@/lib/feeds.server";

// Public feed for the Markets page and the ESG page's market panel (replaces markets-data.php). No visitor data.
const markets = cached(buildMarkets, 300);

export const Route = createFileRoute("/api/feeds/markets.json")({
  server: {
    handlers: {
      GET: async () => {
        try {
          return jsonResponse(await markets(), 300);
        } catch {
          return Response.json({ error: "unavailable" }, { status: 503, headers: { "Cache-Control": "no-store" } });
        }
      },
    },
  },
});
