import { Link, createFileRoute } from "@tanstack/react-router";
import { pageHead } from "@/site/company";
import esgScript from "@/site/legacy/esg";
import { useLegacy } from "@/site/useLegacy";

export const Route = createFileRoute("/_site/esg-advisory")({
  head: () =>
    pageHead({
      title: "ESG, Equator Principles and sustainable finance advisory | Tshusumetso",
      description:
        "Equator Principles, IFC Performance Standards and sustainable finance advisory for banks, developers and corporates, with a live ESG news monitor focused on Africa.",
      path: "/esg-advisory",
    }),
  component: EsgAdvisoryPage,
});

function EsgAdvisoryPage() {
  useLegacy(esgScript);
  return (
    <>
      <section className="page-hero esg-hero">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">ESG advisory</p>
            <h1>ESG, Equator Principles and sustainable finance advisory.</h1>
            <p>
              We support financial institutions, project developers and corporates in aligning with the Equator Principles (EP) and broader
              sustainable finance frameworks. Our expertise helps organisations navigate and apply environmental and social risk management
              standards at the transaction level and across portfolios.
            </p>
          </div>
          <div className="cta-row">
            <a className="btn btn-primary" href="#monitor">
              Open the live ESG monitor
            </a>
            <a className="btn btn-ghost" href="#esg-services">
              Our ESG services
            </a>
          </div>
        </div>
      </section>
      <section className="em-wrap" id="monitor" aria-labelledby="em-title">
        <div className="wrap wide">
          <div className="em">
            <div className="em-bar">
              <div className="em-id">
                <span className="em-live">
                  <i aria-hidden="true"></i>Live
                </span>
                <h2 id="em-title">ESG Monitor</h2>
                <span className="em-clock" id="em-clock" aria-hidden="true">
                  SAST --:--:--
                </span>
              </div>
              <p className="em-meta" id="em-meta" role="status" aria-live="polite">
                Connecting to sources…
              </p>
            </div>
            <div className="em-lenses" role="tablist" aria-label="Filter the monitor">
              <button type="button" role="tab" data-lens="all" aria-selected="true">
                All<b data-count="all"></b>
              </button>
              <button type="button" role="tab" data-lens="regulation" aria-selected="false">
                Regulation<b data-count="regulation"></b>
              </button>
              <button type="button" role="tab" data-lens="finance" aria-selected="false">
                Finance<b data-count="finance"></b>
              </button>
              <button type="button" role="tab" data-lens="climate" aria-selected="false">
                Climate and energy<b data-count="climate"></b>
              </button>
              <button type="button" role="tab" data-lens="nature" aria-selected="false">
                Nature<b data-count="nature"></b>
              </button>
              <button type="button" role="tab" data-lens="social" aria-selected="false">
                Social<b data-count="social"></b>
              </button>
              <button type="button" role="tab" data-lens="africa" aria-selected="false">
                Africa<b data-count="africa"></b>
              </button>
            </div>
            <div className="em-ticker" aria-hidden="true">
              <span className="em-ticker-lbl">Signals</span>
              <div className="em-ticker-win">
                <div className="em-track" id="em-track"></div>
              </div>
            </div>
            <div className="em-grid">
              <section className="em-panel em-map" aria-labelledby="em-map-h">
                <header>
                  <h3 id="em-map-h">Africa signal map</h3>
                  <span className="em-hint">
                    <i className="em-key k1"></i>1 <i className="em-key k2"></i>2 <i className="em-key k3"></i>3+ stories
                  </span>
                </header>
                <div className="em-canvas">
                  <canvas id="em-canvas" aria-hidden="true"></canvas>
                  <div className="em-tip" id="em-tip" hidden></div>
                </div>
                <div className="em-countries" id="em-countries" aria-label="Countries in the news"></div>
              </section>
              <section className="em-panel em-signals" aria-labelledby="em-sig-h">
                <header>
                  <h3 id="em-sig-h">Top signals</h3>
                  <span className="em-hint">Highest priority first</span>
                </header>
                <ol className="em-list" id="em-signals">
                  <li className="em-empty">Loading…</li>
                </ol>
              </section>
              <section className="em-panel em-feed" aria-labelledby="em-feed-h">
                <header>
                  <h3 id="em-feed-h">Live feed</h3>
                  <span className="em-filter" id="em-filter"></span>
                </header>
                <ol className="em-list" id="em-feed" aria-live="polite">
                  <li className="em-empty">Loading…</li>
                </ol>
              </section>
              <section className="em-panel em-fw" aria-labelledby="em-fw-h">
                <header>
                  <h3 id="em-fw-h">Framework watch</h3>
                  <span className="em-hint">Mentions in this window</span>
                </header>
                <ul className="em-bars" id="em-fw"></ul>
              </section>
              <section className="em-panel em-mix" aria-labelledby="em-mix-h">
                <header>
                  <h3 id="em-mix-h">Theme mix</h3>
                  <span className="em-hint">Share of stories</span>
                </header>
                <ul className="em-bars" id="em-mix"></ul>
              </section>
              <section className="em-panel em-mkt" aria-labelledby="em-mkt-h">
                <header>
                  <h3 id="em-mkt-h">Markets</h3>
                  <Link className="em-hint" to="/markets">
                    Full markets page
                  </Link>
                </header>
                <ul className="em-quotes" id="em-mkt">
                  <li className="em-empty">Loading…</li>
                </ul>
              </section>
            </div>
            <p className="em-note">
              Headlines are gathered automatically from public feeds published by ESG Today, Climate Home News, Carbon Brief, Mongabay,
              Inside Climate News, UN News, AllAfrica, Daily Maverick and Moneyweb, and link to the publisher&rsquo;s own site. Themes,
              countries and signal levels are assigned automatically from keywords in each headline and can be wrong. We do not write, check
              or endorse these stories, and nothing here is investment, legal or ESG compliance advice.
            </p>
          </div>
        </div>
      </section>
      <section id="esg-services">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Our services include</p>
            <h2>From policy to transaction to monitoring</h2>
          </div>
          <div className="esg-svc">
            <article className="sv-card mk-reveal" style={{ "--i": "0" }}>
              <h3>Technical advisory on EP implementation</h3>
              <ul className="tick">
                <li>Practical, transaction-level guidance on applying the Equator Principles.</li>
                <li>
                  Support with structuring projects under EP4, integrating the IFC Performance Standards and applicable sector guidelines.
                </li>
              </ul>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "1" }}>
              <h3>Policy and framework development</h3>
              <ul className="tick">
                <li>
                  Drafting and refining environmental and social risk policies, implementation tools and guidance notes aligned with EP and
                  IFC Performance Standard requirements.
                </li>
                <li>Reviewing and upgrading existing environmental and social risk frameworks to global best practice.</li>
              </ul>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "2" }}>
              <h3>Capacity building and training</h3>
              <ul className="tick">
                <li>Customised training workshops for credit officers, deal teams and environmental and social practitioners.</li>
                <li>Online learning modules and technical workshops tailored to client needs.</li>
              </ul>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "3" }}>
              <h3>Stakeholder engagement and representation</h3>
              <ul className="tick">
                <li>
                  Interface with the Equator Principles Association, the IFC, the OECD and other global standards bodies on behalf of
                  clients.
                </li>
                <li>Support during EP Annual Meetings, working groups and external consultations.</li>
              </ul>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "4" }}>
              <h3>Strategic sustainable finance support</h3>
              <ul className="tick">
                <li>
                  Integrating EP standards into wider sustainable finance products such as green bonds, sustainability-linked loans and
                  blended finance structures.
                </li>
                <li>
                  Alignment with ESG regulatory developments that affect sustainable finance, such as the EU Taxonomy, the CSRD and the ISSB
                  Standards.
                </li>
              </ul>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "5" }}>
              <h3>Transaction support</h3>
              <ul className="tick">
                <li>Environmental and social due diligence advice during deal structuring.</li>
                <li>
                  Review of project documentation, such as environmental and social impact assessments and action plans, for EP compliance.
                </li>
                <li>Technical summaries and documentation for investment committee submissions.</li>
              </ul>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "6" }}>
              <h3>Continuous improvement and monitoring</h3>
              <ul className="tick">
                <li>Post-transaction monitoring advisory services.</li>
                <li>Internal audit support for how the environmental and social framework is applied against EP commitments.</li>
              </ul>
            </article>
          </div>
          <div className="sv-band">
            <div>
              <p className="eyebrow">Working towards EP compliance?</p>
              <h2>Talk to us about a transaction, a policy review or training for your team.</h2>
            </div>
            <div className="cta-row">
              <Link className="btn btn-primary" to="/contact">
                Talk to us
              </Link>
              <Link className="btn btn-ghost" to="/services">
                All core services
              </Link>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
