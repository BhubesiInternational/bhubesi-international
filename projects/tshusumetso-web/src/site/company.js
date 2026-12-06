// One source for the company facts the website repeats: header, footer, contact page, structured data and forms.
// Everything here comes from the published tshusumetso.com site; change it here and every page follows.

export const SITE_URL = "https://www.tshusumetso.com";

export const COMPANY = {
  name: "Tshusumetso",
  tagline: "Unlocking Africa's Potential",
  registration: "2024/704201/07",
  email: "info@tshusumetso.com",
  creativeEmail: "creative@tshusumetso.com",
  phone: "+27817641892",
  phoneDisplay: "+27 81 764 1892",
  address: {
    lines: ["Suite 5 Kopano on Empire", "30 Wellington Road, Parktown", "Johannesburg, Gauteng, 2193", "South Africa"],
    street: "Suite 5 Kopano on Empire, 30 Wellington Road, Parktown",
    locality: "Johannesburg",
    region: "Gauteng",
    postalCode: "2193",
    country: "ZA",
  },
};

export const TEAM = [
  {
    id: "princess",
    name: "Princess Mmakosi Ndobe",
    short: "Princess Ndobe",
    role: "Chief Executive Officer",
    email: "princess.ndobe@tshusumetso.com",
    phone: "+27817641892",
    phoneDisplay: "+27 81 764 1892",
    portrait: "/assets/img/portrait-princess-ndobe.jpg",
  },
  {
    id: "bryan",
    name: "Bryan Kgosana Shuping",
    short: "Bryan Shuping",
    role: "Director",
    email: "bryan.shuping@tshusumetso.com",
    phone: "+27824583853",
    phoneDisplay: "+27 82 458 3853",
    portrait: "/assets/img/portrait-bryan-shuping.jpg",
  },
  {
    id: "sibusiso",
    name: "Sibusiso Ethan Ntuli",
    short: "Sibusiso Ntuli",
    role: "Market Access, Partnerships and Impact Manager",
    email: "sibusiso.ntuli@tshusumetso.com",
    phone: "+27615450332",
    phoneDisplay: "+27 61 545 0332",
    portrait: "/assets/img/portrait-sibusiso-ntuli.jpg",
  },
];

// The main navigation. `hash` entries are sections of the home page.
export const NAV = [
  { label: "About", to: "/about" },
  { label: "Services", to: "/services" },
  { label: "ESG advisory", to: "/esg-advisory" },
  { label: "Who we serve", to: "/", hash: "clients" },
  { label: "Leadership", to: "/", hash: "team" },
  { label: "Markets", to: "/markets" },
  { label: "Contact", to: "/contact" },
  { label: "Client onboarding", to: "/onboarding" },
];

export const FOOTER_LINKS = [
  { label: "About", to: "/about" },
  { label: "Services", to: "/services" },
  { label: "ESG advisory", to: "/esg-advisory" },
  { label: "Markets", to: "/markets" },
  { label: "Contact", to: "/contact" },
  { label: "Client onboarding", to: "/onboarding" },
  { label: "Client portal", to: "/portal" },
  { label: "Privacy", to: "/privacy" },
  { label: "Terms", to: "/terms" },
];

// schema.org FinancialService, as the original home page published it.
export function organizationJsonLd() {
  return {
    "@context": "https://schema.org",
    "@type": "FinancialService",
    name: COMPANY.name,
    url: `${SITE_URL}/`,
    logo: `${SITE_URL}/assets/img/logo.png`,
    image: `${SITE_URL}/assets/img/og-image.jpg`,
    email: COMPANY.email,
    telephone: COMPANY.phone,
    slogan: COMPANY.tagline,
    contactPoint: [
      {
        "@type": "ContactPoint",
        contactType: "customer service",
        email: COMPANY.email,
        telephone: COMPANY.phone,
        areaServed: "ZA",
        availableLanguage: "English",
      },
    ],
    address: {
      "@type": "PostalAddress",
      streetAddress: COMPANY.address.street,
      addressLocality: COMPANY.address.locality,
      addressRegion: COMPANY.address.region,
      postalCode: COMPANY.address.postalCode,
      addressCountry: COMPANY.address.country,
    },
    areaServed: "Africa",
  };
}

// Per-page head: title, description, canonical URL and social cards.
export function pageHead({ title, description, path }) {
  const url = `${SITE_URL}${path}`;
  return {
    meta: [
      { title },
      { name: "description", content: description },
      { property: "og:type", content: "website" },
      { property: "og:site_name", content: COMPANY.name },
      { property: "og:title", content: title },
      { property: "og:description", content: description },
      { property: "og:url", content: url },
      { property: "og:image", content: `${SITE_URL}/assets/img/og-image.jpg` },
      { property: "og:image:width", content: "1200" },
      { property: "og:image:height", content: "630" },
      { property: "og:locale", content: "en_ZA" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
    links: [{ rel: "canonical", href: url }],
  };
}
