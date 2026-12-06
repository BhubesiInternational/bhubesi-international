// Head tags for the app side of the site: the client portal and the sign-in pages. Their UI uses Inter, Cinzel and
// JetBrains Mono from Google Fonts. The public website never loads these: its privacy policy promises that its pages
// do not contact third-party font providers, and it self-hosts its own fonts.
const GOOGLE_FONTS =
  "https://fonts.googleapis.com/css2?family=Cinzel:wght@400..700&family=Inter:wght@300..700&family=JetBrains+Mono:wght@400;500&display=swap";

export function appHead(title) {
  return {
    meta: [{ title: `${title} | Tshusumetso` }, { name: "robots", content: "noindex" }],
    links: [
      { rel: "preconnect", href: "https://fonts.googleapis.com" },
      { rel: "preconnect", href: "https://fonts.gstatic.com", crossOrigin: "anonymous" },
      { rel: "stylesheet", href: GOOGLE_FONTS },
    ],
  };
}
