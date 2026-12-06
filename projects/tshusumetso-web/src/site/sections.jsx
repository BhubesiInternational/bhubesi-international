import { Link } from "@tanstack/react-router";
import { COMPANY } from "@/site/company";

// Sections added in the rebuild. Every statement here restates something the published site already says (the
// onboarding form and its engagement terms, the onboarding confirmation, the services and privacy pages); nothing is
// new about the company. If a fact changes, change it on its source page too.

// The path from first contact to a credit decision, as the onboarding confirmation page describes it.
const STEPS = [
  [
    "Tell us about the project",
    "Send an enquiry or complete the client onboarding form: who you are, what the project is, where it stands and what funding it needs.",
  ],
  ["Review", "A Tshusumetso credit analyst reviews your form and may email you a question."],
  ["Portal access", "Once the analyst confirms your form, you are invited to your private client portal."],
  [
    "Documents",
    "In the portal you sign the NDA and upload your verification documents against a clear checklist, such as signed contracts, tender awards and guarantees.",
  ],
  [
    "Verification and decision",
    "Your analyst verifies each document and prepares your application for our credit committee. You follow every step in the portal.",
  ],
];

export function EngagementProcess() {
  return (
    <section id="process" className="x-process">
      <div className="wrap">
        <div className="sec-head">
          <p className="eyebrow">How an engagement works</p>
          <h2>From first conversation to credit committee</h2>
          <p>A clear sequence, so you always know what happens next and what we need from you.</p>
        </div>
        <ol className="x-steps">
          {STEPS.map(([title, text], i) => (
            <li key={title}>
              <span className="x-num" aria-hidden="true">
                {String(i + 1).padStart(2, "0")}
              </span>
              <h3>{title}</h3>
              <p>{text}</p>
            </li>
          ))}
        </ol>
        <div className="cta-row">
          <Link className="btn btn-primary" to="/onboarding">
            Start client onboarding
          </Link>
          <Link className="btn btn-ghost" to="/portal">
            Existing client? Sign in
          </Link>
        </div>
      </div>
    </section>
  );
}

// The sector niches listed on the onboarding form.
export const FOCUS_SECTORS = [
  "Carbon and biodiversity markets",
  "Water reuse and desalination",
  "Nature-based solutions for cities",
  "Bioenergy (biogas and biomass)",
  "Localised climate resilience",
  "Micro-hydro power",
  "Sustainable tourism infrastructure",
  "Community-managed water systems",
  "Agri-business development",
  "Blue economy projects",
  "Affordable green housing",
  "Digital ESG data infrastructure",
  "Agroforestry and carbon farming",
  "Waste-to-value projects",
];

export function SectorFocus() {
  return (
    <section id="sectors" className="x-sectors">
      <div className="wrap">
        <div className="sec-head">
          <p className="eyebrow">Where we focus</p>
          <h2>Sectors we structure capital for</h2>
          <p>
            Infrastructure and ESG-aligned projects across Africa, with particular depth in these niches. Projects in other sectors are
            welcome too.
          </p>
        </div>
        <ul className="x-chips">
          {FOCUS_SECTORS.map((s) => (
            <li key={s}>{s}</li>
          ))}
        </ul>
      </div>
    </section>
  );
}

const FAQ = [
  [
    "Who do you work with?",
    "Two sides of the same deal. Investors and development funders who want African infrastructure and ESG-aligned projects with the risks mapped before capital is committed, and developers, governments and communities who need a partner to structure their project in terms international funders understand.",
  ],
  [
    "How do I become a client?",
    "Complete the client onboarding form. A credit analyst reviews it and may email you a question. Once your form is confirmed, you are invited to the client portal, where you sign the NDA and upload your documents.",
  ],
  [
    "What documents will you need?",
    "Standard FICA and KYC documents. For a company, trust or other entity: registration documents, IDs of directors, trustees or members, beneficial ownership, proof of address, tax and VAT details, a signing authority and a bank confirmation letter. For an individual: ID, proof of address, tax number, proof of source of funds and a bank confirmation letter. Please upload them in the portal rather than sending them by email.",
  ],
  [
    "How are your fees structured?",
    "On a retainer, a success fee or a hybrid of the two, as agreed in your engagement letter. Invoices are payable within 30 days, with VAT at 15% where applicable. The engagement letter sets out milestones, deliverables and the reporting cadence.",
  ],
  [
    "How do you handle conflicts of interest and confidentiality?",
    "All client information is kept confidential and used only for the engagement. We disclose any actual or potential conflict of interest before work begins.",
  ],
  [
    "Which ESG standards do you work to?",
    "We align projects with the IFC Performance Standards, the Equator Principles, the AfDB environmental and social safeguards and other frameworks funders apply, and prepare the impact and DFI reporting that goes with them.",
  ],
  [
    "How is my personal information protected?",
    "We process personal information in line with the Protection of Personal Information Act (POPIA), as our Privacy Policy explains. Client documents are exchanged in the private portal, where access is by invitation only.",
  ],
];

export function Faq() {
  return (
    <section id="faq" className="x-faq">
      <div className="wrap">
        <div className="sec-head">
          <p className="eyebrow">Questions</p>
          <h2>Before you get in touch</h2>
        </div>
        <div className="x-qa">
          {FAQ.map(([q, a]) => (
            <details key={q}>
              <summary>{q}</summary>
              <p>{a}</p>
            </details>
          ))}
        </div>
        <p className="fine">
          Something else? Email <a href={`mailto:${COMPANY.email}`}>{COMPANY.email}</a> or see our <Link to="/privacy">Privacy Policy</Link>{" "}
          and <Link to="/terms">Terms of Use</Link>.
        </p>
      </div>
    </section>
  );
}

// schema.org FAQPage for the same questions, so search engines can show them.
export function faqJsonLd() {
  return {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    mainEntity: FAQ.map(([q, a]) => ({ "@type": "Question", name: q, acceptedAnswer: { "@type": "Answer", text: a } })),
  };
}
