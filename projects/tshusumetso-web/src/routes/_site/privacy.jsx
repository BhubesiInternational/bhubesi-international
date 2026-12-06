import { createFileRoute } from "@tanstack/react-router";
import { pageHead } from "@/site/company";

export const Route = createFileRoute("/_site/privacy")({
  head: () =>
    pageHead({
      title: "Privacy Policy | Tshusumetso",
      description:
        "How Tshusumetso collects, uses and protects personal information, in line with the Protection of Personal Information Act (POPIA).",
      path: "/privacy",
    }),
  component: PrivacyPage,
});

function PrivacyPage() {
  return (
    <>
      <section className="page-hero">
        <div className="wrap prose">
          <p className="eyebrow">Legal</p>
          <h1>Privacy Policy</h1>
          <p className="updated">Last updated: 1 December 2026</p>
          <p>
            Tshusumetso (registration no. 2024/704201/07, Suite 5 Kopano on Empire, 30 Wellington Road, Parktown, Johannesburg, Gauteng,
            2193) is the responsible party for personal information collected through this website. This policy explains what we collect,
            why, and your rights under the Protection of Personal Information Act, 2013 (POPIA).
          </p>
          <h2>What we collect</h2>
          <p>
            <b>When you use the contact form:</b> your name, email address, organisation and the message you write.
          </p>
          <p>
            <b>When you complete the client onboarding form:</b> the legal name and trading name of the client; registration and VAT
            numbers; physical and postal addresses; the contact person’s name, position, email address and mobile number; your website and
            industry; who referred you; the project details you give us (services required, project name, sector, stage, funding sought,
            countries, intended funders, timeline and description); which FICA documents you have ready; and your typed name and consent as
            a signature.
          </p>
          <p>
            <b>Automatically:</b> when you submit a form we record your IP address to prevent abuse. The server that hosts this website also
            keeps standard technical logs.
          </p>
          <p>
            We do not ask you to upload identity or other FICA documents through this website. If you send such documents to us by other
            means, we handle them as described in this policy.
          </p>
          <h2>Why we use it</h2>
          <ul>
            <li>To respond to your enquiry and to onboard you as a client.</li>
            <li>
              To meet our legal obligations, including identifying and verifying clients under the Financial Intelligence Centre Act (FICA).
            </li>
            <li>To perform and administer our engagement with you.</li>
            <li>To keep the website and our systems secure and to prevent spam and fraud.</li>
          </ul>
          <p>
            We rely on your consent, on the need to conclude or perform a contract with you, on legal obligations, and on our legitimate
            interest in running a secure business.
          </p>
          <h2>Who we share it with</h2>
          <p>
            We do not sell personal information. We share it only with service providers who help us run the website and email (such as our
            hosting and email provider), professional advisers, and funders, regulators or authorities where you ask us to or the law
            requires. Where a service provider handles information for us, we expect it to protect it appropriately.
          </p>
          <p>
            Some providers may store or process information outside South Africa. Where that happens, we take reasonable steps to make sure
            the information remains protected.
          </p>
          <h2>How long we keep it</h2>
          <p>
            We keep personal information only for as long as we need it for the purposes above. Records we must keep under FICA are retained
            for at least five years after the business relationship ends. Enquiries that do not lead to an engagement are deleted when they
            are no longer needed.
          </p>
          <h2>How we protect it</h2>
          <p>
            We use encrypted connections (HTTPS), restrict access to the mailboxes that receive form submissions, limit how often forms can
            be submitted, and apply security controls to the website and hosting account. No system is completely secure, so please do not
            send sensitive documents by unsecured means. If we learn of a breach that affects your information, we will notify you and the
            Information Regulator as the law requires.
          </p>
          <h2>Client portal</h2>
          <p>
            Clients use our client portal by invitation. It is hosted for us by our technology provider, Base44, and is reached through
            tshusumetso.com/portal. In it we process the information, agreements, messages and documents you provide, only to assess,
            structure and fund your application. Only you and the Tshusumetso staff working on your case can see your information. Records
            that the law requires us to keep, for example under FICA, are held for the required period. The portal uses sign-in cookies set
            by the portal itself.
          </p>
          <h2>Cookies and tracking</h2>
          <p>
            This website does not use advertising or analytics cookies. Our forms use a short-lived technical session cookie to help prevent
            abuse. The Markets page is prepared on our server: your browser does not contact any outside data provider, and no information
            about you is sent to them. Fonts are hosted on our own servers, so your browser does not contact third-party font providers. If
            we add analytics in future, we will update this policy first.
          </p>
          <h2>Your rights</h2>
          <p>
            You may ask us to confirm what personal information we hold about you, to correct or delete it, to stop using it, or to withdraw
            your consent, subject to our legal obligations (for example, FICA record keeping). To do so, contact our Information Officer at{" "}
            <a href="mailto:info@tshusumetso.com">info@tshusumetso.com</a>. If you are unhappy with how we handle your information, you may
            complain to the Information Regulator at{" "}
            <a href="https://inforegulator.org.za" rel="noopener">
              inforegulator.org.za
            </a>
            .
          </p>
          <h2>Changes</h2>
          <p>We may update this policy from time to time. The date at the top shows when it was last changed.</p>
          <h2>Contact</h2>
          <p>
            Tshusumetso, Suite 5 Kopano on Empire, 30 Wellington Road, Parktown, Johannesburg, Gauteng, 2193. Email{" "}
            <a href="mailto:info@tshusumetso.com">info@tshusumetso.com</a>. Phone <a href="tel:+27817641892">+27 81 764 1892</a>.
          </p>
        </div>
      </section>
    </>
  );
}
