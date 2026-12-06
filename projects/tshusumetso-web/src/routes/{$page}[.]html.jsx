import { createFileRoute, redirect } from "@tanstack/react-router";

// The original site's addresses (/about.html, /onboarding-received.html, ...) move permanently to the clean ones,
// so bookmarks, shared links and search results keep working. An unknown *.html goes to the home page.
const MOVED = {
  home: "/",
  index: "/",
  about: "/about",
  services: "/services",
  "esg-advisory": "/esg-advisory",
  markets: "/markets",
  onboarding: "/onboarding",
  "onboarding-received": "/onboarding/received",
  "thank-you": "/contact",
  contact: "/contact",
  privacy: "/privacy",
  terms: "/terms",
};

export const Route = createFileRoute("/{$page}.html")({
  beforeLoad: ({ params }) => {
    throw redirect({ href: MOVED[params.page] ?? "/", statusCode: 301 });
  },
});
