import { Link, createFileRoute } from "@tanstack/react-router";
import { pageHead, organizationJsonLd } from "@/site/company";
import mainScript from "@/site/legacy/main";
import enquiryScript from "@/site/legacy/enquiry";
import { ContactBlock } from "@/site/ContactBlock";
import { EngagementProcess, Faq, faqJsonLd } from "@/site/sections";
import { useLegacy } from "@/site/useLegacy";
import { sendEnquiry } from "@/site/forms";

export const Route = createFileRoute("/_site/")({
  head: () => ({
    ...pageHead({
      title: "Tshusumetso | Capital, structured to transform Africa",
      description:
        "Tshusumetso connects global investors and development funders with infrastructure and ESG-aligned projects across Africa, and structures the capital so they get built.",
      path: "/",
    }),
    scripts: [
      { type: "application/ld+json", children: JSON.stringify(organizationJsonLd()) },
      { type: "application/ld+json", children: JSON.stringify(faqJsonLd()) },
    ],
  }),
  component: HomePage,
});

function HomePage() {
  useLegacy([mainScript, enquiryScript], { submit: sendEnquiry });
  return (
    <>
      <div className="hero">
        <div className="wrap hero-inner">
          <div className="hero-copy">
            <p className="eyebrow">Advisory and finance syndication · Johannesburg</p>
            <h1>
              Capital, structured to <em>transform</em>.
            </h1>
            <p className="lede">
              Tshusumetso connects global investors and development funders with infrastructure and ESG-aligned projects across Africa, and
              structures the capital so those projects get built.
            </p>
            <div className="actions">
              <Link className="btn btn-primary" to="/contact">
                Start a conversation
              </Link>
              <Link className="btn btn-ghost" to="/" hash="services">
                What we do
              </Link>
            </div>
          </div>
        </div>
        <div className="stage" id="stage">
          <canvas
            id="map"
            role="img"
            aria-label="Animated map of Africa. Points of light leave Johannesburg for cities across the continent, and each arrival lights up the land around it."
          ></canvas>
          <p className="legend" aria-label="Map key">
            <span className="sr">Map key: </span>
            <span>
              <i className="cap"></i>Capital
            </span>{" "}
            <span>
              <i className="imp"></i>Impact
            </span>
          </p>
        </div>
      </div>
      <section id="services">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">What we do</p>
            <h2>Four ways we move a project forward</h2>
            <p>
              From the first feasibility study to the last community training session, each service reduces risk for the people putting
              money in and raises the odds the project lasts.
            </p>
          </div>
          <div className="cards">
            <article className="card">
              <div className="glyph">
                <canvas data-glyph="derisk" aria-hidden="true"></canvas>
              </div>
              <h3>Project development and de-risking</h3>
              <p>
                Feasibility studies, regulatory navigation, ESG integration and stakeholder engagement that turn an idea into something a
                funder can back.
              </p>
            </article>
            <article className="card">
              <div className="glyph">
                <canvas data-glyph="stack" aria-hidden="true"></canvas>
              </div>
              <h3>Financial structuring</h3>
              <p>Blended finance that combines concessional capital, guarantees, private equity and grants into one workable structure.</p>
            </article>
            <article className="card">
              <div className="glyph">
                <canvas data-glyph="arcs" aria-hidden="true"></canvas>
              </div>
              <h3>ESG and impact advisory</h3>
              <p>Alignment with frameworks including IFC standards, the Equator Principles, SBTi and the EU Taxonomy.</p>
              <Link className="more" to="/esg-advisory">
                ESG advisory and live monitor
              </Link>
            </article>
            <article className="card">
              <div className="glyph">
                <canvas data-glyph="net" aria-hidden="true"></canvas>
              </div>
              <h3>Capacity building</h3>
              <p>
                Training and governance support for local governments, developers and communities, so projects keep working after financial
                close.
              </p>
            </article>
          </div>
          <div className="cta-row">
            <Link className="btn btn-ghost" to="/services">
              See all core services
            </Link>
            <Link className="btn btn-ghost" to="/esg-advisory">
              ESG and Equator Principles advisory
            </Link>
          </div>
        </div>
      </section>
      <div className="statement">
        <div className="wrap">
          <p>
            Unlocking Africa's Potential with <b>Capital Confidence.</b>
          </p>
        </div>
      </div>
      <section id="clients">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Who we serve</p>
            <h2>One bridge, two sides</h2>
          </div>
          <div className="split">
            <div className="panel">
              <p className="eyebrow">Investors and funders</p>
              <h3>Projects with the risks mapped before capital is committed</h3>
              <p>
                A pipeline of structured African infrastructure and ESG-aligned projects, prepared to the standards global capital expects.
              </p>
            </div>
            <div className="panel">
              <p className="eyebrow">Developers, governments, communities</p>
              <h3>A partner that speaks both languages</h3>
              <p>We translate local projects into terms international funders understand, and build local capability along the way.</p>
            </div>
          </div>
        </div>
      </section>
      <EngagementProcess />
      <section id="team" style={{ paddingTop: "0" }}>
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Leadership</p>
            <h2>The people behind the structure</h2>
          </div>
          <div className="people">
            <div className="person">
              <img src="/assets/img/portrait-princess-ndobe.jpg" alt="Princess Mmakosi Ndobe" width="800" height="1000" loading="lazy" />
              <div>
                <h3>Princess Mmakosi Ndobe</h3>
                <p>Chief Executive Officer</p>
                <small>
                  <a href="mailto:princess.ndobe@tshusumetso.com">princess.ndobe@tshusumetso.com</a>
                </small>
                <Link className="more" to="/about" hash="princess">
                  Read full profile
                </Link>
              </div>
            </div>
            <div className="person">
              <img src="/assets/img/portrait-bryan-shuping.jpg" alt="Bryan Kgosana Shuping" width="800" height="1000" loading="lazy" />
              <div>
                <h3>Bryan Kgosana Shuping</h3>
                <p>Director</p>
                <small>
                  <a href="mailto:bryan.shuping@tshusumetso.com">bryan.shuping@tshusumetso.com</a>
                </small>
                <Link className="more" to="/about" hash="bryan">
                  Read full profile
                </Link>
              </div>
            </div>
            <div className="person">
              <img src="/assets/img/portrait-sibusiso-ntuli.jpg" alt="Sibusiso Ethan Ntuli" width="800" height="1000" loading="lazy" />
              <div>
                <h3>Sibusiso Ethan Ntuli</h3>
                <p>Market Access, Partnerships and Impact Manager</p>
                <small>
                  <a href="mailto:sibusiso.ntuli@tshusumetso.com">sibusiso.ntuli@tshusumetso.com</a>
                </small>
                <Link className="more" to="/about" hash="sibusiso">
                  Read full profile
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section id="portal" className="pt-sec">
        <div className="wrap">
          <div className="pt-grid">
            <div className="pt-copy">
              <p className="eyebrow">Client portal</p>
              <h2>Your funding journey, in one private place.</h2>
              <p>
                Every Tshusumetso client gets a secure workspace that follows their application from onboarding to the credit committee
                decision. You always know where things stand and exactly what we need from you next.
              </p>
              <ul className="tick">
                <li>A personal view of each application, with your next step spelled out</li>
                <li>Agreements signed online and documents uploaded against a clear checklist</li>
                <li>Every document verified by a Tshusumetso credit analyst, with questions answered in one place</li>
                <li>Access by invitation only, once we have reviewed your onboarding form</li>
              </ul>
              <div className="cta-row">
                <Link className="btn btn-primary" to="/portal">
                  Sign in to the client portal
                </Link>
                <Link className="btn btn-ghost" to="/onboarding">
                  Not a client yet? Start onboarding
                </Link>
              </div>
              <p className="fine">Access is by invitation. Protected under POPIA.</p>
            </div>
            <div className="pt-mock" aria-hidden="true">
              <div className="pt-win">
                <div className="pt-bar">
                  <i></i>
                  <i></i>
                  <i></i>
                  <span>Client portal</span>
                </div>
                <p className="pt-eyebrow">Your organisation</p>
                <p className="pt-h">Good morning</p>
                <div className="pt-card">
                  <div className="pt-row">
                    <b>Portfolio funding application</b>
                    <span className="pt-pill">Under verification</span>
                  </div>
                  <ol className="pt-track">
                    <li className="d">Draft</li>
                    <li className="d">Submitted</li>
                    <li className="n">Verification</li>
                    <li>Verified</li>
                    <li>Committee</li>
                    <li>Decision</li>
                  </ol>
                  <div className="pt-next">
                    <small>Your next step</small>
                    <b>Reply to the analyst&rsquo;s question</b>
                  </div>
                </div>
                <div className="pt-docs">
                  <span className="ok">Company registration</span>
                  <span className="ok">Tax compliance</span>
                  <span className="q">Bank statements</span>
                  <span>Financial model</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <Faq />
      <section id="contact" style={{ paddingTop: "0" }}>
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Contact</p>
            <h2>Tell us about the project</h2>
          </div>
          <ContactBlock />
        </div>
      </section>
    </>
  );
}
