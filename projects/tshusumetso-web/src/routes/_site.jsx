import { Outlet, createFileRoute } from "@tanstack/react-router";
import { SiteFooter, SiteHeader } from "@/site/SiteChrome";
import siteExtraCss from "@/site/site-extra.css?url";
import siteCss from "@/site/site.css?url";

// The public website: every page under src/routes/_site/ (their URLs carry no "_site" segment). Server-rendered for
// search engines and fast first paint. Its stylesheet and self-hosted fonts load only here, so the portal's
// Tailwind UI and the website's design never meet on one page.
export const Route = createFileRoute("/_site")({
  head: () => ({
    links: [
      { rel: "preload", href: "/assets/fonts/figtree-latin-400-normal.woff2", as: "font", type: "font/woff2", crossOrigin: "anonymous" },
      { rel: "preload", href: "/assets/fonts/unbounded-latin-600-normal.woff2", as: "font", type: "font/woff2", crossOrigin: "anonymous" },
      { rel: "stylesheet", href: siteCss },
      { rel: "stylesheet", href: siteExtraCss },
    ],
  }),
  component: SiteLayout,
});

function SiteLayout() {
  return (
    <div className="site">
      <a className="skip" href="#main">
        Skip to content
      </a>
      <SiteHeader />
      <main id="main">
        <Outlet />
      </main>
      <SiteFooter />
    </div>
  );
}
