import { Link, createFileRoute } from "@tanstack/react-router";
import { COMPANY, pageHead } from "@/site/company";
import { ContactBlock } from "@/site/ContactBlock";
import enquiryScript from "@/site/legacy/enquiry";
import { sendEnquiry } from "@/site/forms";
import { Faq } from "@/site/sections";
import { useLegacy } from "@/site/useLegacy";

export const Route = createFileRoute("/_site/contact")({
  head: () =>
    pageHead({
      title: "Contact | Tshusumetso",
      description:
        "Talk to Tshusumetso about structuring capital for an infrastructure or ESG-aligned project in Africa. Offices in Parktown, Johannesburg.",
      path: "/contact",
    }),
  component: ContactPage,
});

function ContactPage() {
  useLegacy(enquiryScript, { submit: sendEnquiry });
  return (
    <>
      <section className="page-hero x-contact-hero">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Contact</p>
            <h1>Tell us about the project.</h1>
            <p>
              A few lines on the sector, the location and where the project stands today are enough to start. We reply from Johannesburg,
              and if it is a fit we will map the route to financial close with you.
            </p>
          </div>
          <div className="x-reach">
            <Link to="/onboarding">
              <b>Ready to engage?</b>
              <span>Complete the client onboarding form</span>
            </Link>
            <Link to="/portal">
              <b>Already a client?</b>
              <span>Sign in to the client portal</span>
            </Link>
            <a href={`mailto:${COMPANY.email}`}>
              <b>Prefer email?</b>
              <span>{COMPANY.email}</span>
            </a>
          </div>
        </div>
      </section>
      <section id="contact">
        <div className="wrap">
          <ContactBlock />
        </div>
      </section>
      <Faq />
    </>
  );
}
