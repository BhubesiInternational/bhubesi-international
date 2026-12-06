import { Link, createFileRoute } from "@tanstack/react-router";
import { pageHead } from "@/site/company";

export const Route = createFileRoute("/_site/terms")({
  head: () =>
    pageHead({
      title: "Website Terms of Use | Tshusumetso",
      description: "The terms that apply to your use of the Tshusumetso website.",
      path: "/terms",
    }),
  component: TermsPage,
});

function TermsPage() {
  return (
    <>
      <section className="page-hero">
        <div className="wrap prose">
          <p className="eyebrow">Legal</p>
          <h1>Website Terms of Use</h1>
          <p className="updated">Last updated: 11 November 2026</p>
          <p>By using this website you agree to these terms. If you do not agree, please do not use the website.</p>
          <h2>General information only</h2>
          <p>
            The content on this website is general information about Tshusumetso and its services. It is not financial, investment, legal,
            tax or other professional advice, and it is not an offer, invitation or solicitation to buy or sell any financial product or to
            invest in any project. Any engagement with Tshusumetso is governed by a written engagement letter or mandate that we agree with
            you.
          </p>
          <h2>No guarantees</h2>
          <p>
            We take care to keep the website accurate and up to date, but we give no warranty that it is complete, current or error-free.
            References to qualifying for funding, to project outcomes or to results are indicative only and are not promises of funding or
            approval.
          </p>
          <h2>Intellectual property</h2>
          <p>
            The Tshusumetso name, logo, text, design and other content on this website belong to Tshusumetso or its licensors. You may view
            and print pages for your own use. You may not copy, adapt or republish the content for any other purpose without our written
            permission.
          </p>
          <h2>Information you send us</h2>
          <p>
            Please give us accurate information in our forms. How we use personal information is explained in our{" "}
            <Link to="/privacy">Privacy Policy</Link>. Do not use the website to send unlawful, harmful or misleading material, or to
            attempt to disrupt or gain unauthorised access to it.
          </p>
          <h2>Links to other websites</h2>
          <p>
            The Markets page shows headlines linked from other publishers and indicative market figures from public sources. These are
            provided for general information only, may be delayed or incorrect, are not investment, legal or tax advice, and do not mean we
            endorse the publisher or its views. Check figures with your own source before you rely on them.
          </p>
          <p>The website may link to third-party sites. We do not control them and are not responsible for their content or practices.</p>
          <h2>Limitation of liability</h2>
          <p>
            To the fullest extent the law allows, Tshusumetso is not liable for any loss or damage arising from your use of, or reliance on,
            this website. Nothing in these terms limits liability that cannot be limited by law.
          </p>
          <h2>Changes and governing law</h2>
          <p>
            We may change these terms at any time by updating this page. These terms are governed by the laws of the Republic of South
            Africa.
          </p>
          <h2>Contact</h2>
          <p>
            Questions about these terms: <a href="mailto:info@tshusumetso.com">info@tshusumetso.com</a>.
          </p>
        </div>
      </section>
    </>
  );
}
