import { Link, createFileRoute } from "@tanstack/react-router";
import { z } from "zod";
import { COMPANY, pageHead } from "@/site/company";

// Shown after the onboarding form is accepted. The reference comes from the server's answer, passed in the URL.
export const Route = createFileRoute("/_site/onboarding_/received")({
  validateSearch: z.object({
    ref: z
      .string()
      .regex(/^TSH-\d{6}-[A-Z0-9]{5}$/)
      .optional()
      .catch(undefined),
  }),
  head: () => {
    const head = pageHead({
      title: "Onboarding received | Tshusumetso",
      description: "Your onboarding form has been received.",
      path: "/onboarding/received",
    });
    return { ...head, meta: [...head.meta, { name: "robots", content: "noindex" }] };
  },
  component: ReceivedPage,
});

function ReceivedPage() {
  const { ref } = Route.useSearch();
  return (
    <section className="page-hero">
      <div className="wrap sec-head">
        <p className="eyebrow">Client onboarding</p>
        <h1>Thank you for choosing Tshusumetso.</h1>
        <p>We are pleased to begin working with you and want the start to be simple and well organised.</p>
        {ref && (
          <p>
            Your reference number is <b style={{ fontFamily: "var(--font-mono)", color: "var(--mint)" }}>{ref}</b>. Please quote it in any
            correspondence.
          </p>
        )}
        <p>Here is what happens next:</p>
        <ol className="steps-plain">
          <li>
            <b>Review.</b> A Tshusumetso credit analyst reviews your form and may email you a question.
          </li>
          <li>
            <b>Portal access.</b> Once the analyst confirms your form, you receive an invitation to your private client portal.
          </li>
          <li>
            <b>Documents.</b> In the portal you sign the NDA and upload your verification documents and proof of validity, such as signed
            contracts, tender awards and guarantees.
          </li>
          <li>
            <b>Verification and decision.</b> Your analyst verifies each document and prepares your application for our credit committee.
            You can follow every step in the portal.
          </li>
        </ol>
        <p>Please do not email your documents. Upload them in the portal once you have access.</p>
        <p>
          If anything is unclear, email <a href={`mailto:${COMPANY.email}`}>{COMPANY.email}</a> and we will help you complete it.
        </p>
        <p className="muted" style={{ marginTop: "28px" }}>
          Yours sincerely,
          <br />
          <b style={{ color: "var(--fg)" }}>Princess Ndobe</b>
          <br />
          Chief Executive Officer, Tshusumetso
        </p>
        <p>
          <Link className="btn btn-ghost" to="/">
            Back to home
          </Link>
        </p>
      </div>
    </section>
  );
}
