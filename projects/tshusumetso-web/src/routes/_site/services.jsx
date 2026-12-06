import { Link, createFileRoute } from "@tanstack/react-router";
import { pageHead } from "@/site/company";
import servicesScript from "@/site/legacy/services";
import { SectorFocus } from "@/site/sections";
import { useLegacy } from "@/site/useLegacy";

export const Route = createFileRoute("/_site/services")({
  head: () =>
    pageHead({
      title: "Core services | Tshusumetso",
      description:
        "Boutique advisory that connects global funders with African projects: stakeholder engagement, deal structuring, de-risking, ESG and DFI reporting, and execution to financial close.",
      path: "/services",
    }),
  component: ServicesPage,
});

function ServicesPage() {
  useLegacy(servicesScript);
  return (
    <>
      <section className="page-hero sv-hero">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Core services</p>
            <h1>End-to-end advisory that takes African projects to financial close.</h1>
            <p>
              Tshusumetso is a specialised consultancy that connects global funders and investors with impactful opportunities in Africa.
              Through our deep local networks we offer boutique, bespoke advisory: sourcing high-potential projects, structuring complex
              financing, de-risking investments through tailored strategies, and managing the full cycle to financial close. Every
              engagement is built for seamless execution and for the greatest social, environmental and financial impact from each deal.
            </p>
          </div>
          <div className="cta-row">
            <Link className="btn btn-primary" to="/onboarding">
              Start client onboarding
            </Link>
            <Link className="btn btn-ghost" to="/esg-advisory">
              ESG and Equator Principles advisory
            </Link>
          </div>
        </div>
      </section>
      <section style={{ paddingTop: "0" }}>
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Our approach</p>
            <h2>Six services, one integrated team</h2>
          </div>
          <div className="sv-core">
            <article className="sv-card mk-reveal" style={{ "--i": "0" }}>
              <div className="glyph">
                <canvas data-glyph="net" aria-hidden="true"></canvas>
              </div>
              <h3>Stakeholder engagement</h3>
              <p>Bridging the gap between investors and local actors for seamless partnerships.</p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "1" }}>
              <div className="glyph">
                <canvas data-glyph="stack" aria-hidden="true"></canvas>
              </div>
              <h3>Deal sourcing and structuring</h3>
              <p>Tailoring investments and financial models to suit local market conditions.</p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "2" }}>
              <div className="glyph">
                <canvas data-glyph="derisk" aria-hidden="true"></canvas>
              </div>
              <h3>De-risking</h3>
              <p>Using our extensive local knowledge to identify and mitigate risks for a successful project.</p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "3" }}>
              <div className="glyph">
                <canvas data-glyph="arcs" aria-hidden="true"></canvas>
              </div>
              <h3>ESG impact and DFI reporting</h3>
              <p>Ensuring alignment with impact goals, compliance and effective reporting from start to finish.</p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "4" }}>
              <div className="glyph">
                <canvas data-glyph="derisk" aria-hidden="true"></canvas>
              </div>
              <h3>ESG risk management and due diligence</h3>
              <p>
                Ensuring alignment with the IFC Performance Standards, the Equator Principles, the AfDB environmental and social safeguards
                and other ESG compliance standards.
              </p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "5" }}>
              <div className="glyph">
                <canvas data-glyph="net" aria-hidden="true"></canvas>
              </div>
              <h3>Ongoing execution</h3>
              <p>Managing the project lifecycle and sustaining stakeholder alignment.</p>
            </article>
          </div>
        </div>
      </section>
      <section>
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">In detail</p>
            <h2>How we deliver</h2>
          </div>
          <nav className="sv-jump" aria-label="Services on this page">
            <a href="#stakeholders">Stakeholder engagement and relationship management</a>
            <a href="#deals">Deal sourcing and structuring</a>
            <a href="#risk">Risk management and de-risking</a>
            <a href="#impact">Impact measurement and reporting</a>
            <a href="#execution">Ongoing stakeholder liaison and project execution</a>
            <a href="#funding">Funding access</a>
            <a href="#advisory">Advisory services</a>
          </nav>
          <article className="sv-detail mk-reveal" id="stakeholders">
            <h3>Stakeholder engagement and relationship management</h3>
            <div>
              <p>
                Our strength lies in our local network. We have established relationships with governments, local businesses, community
                leaders and development institutions across Africa. These relationships enable us to:
              </p>
              <ul className="tick">
                <li>Map key stakeholders and identify influential decision-makers across all sectors.</li>
                <li>Facilitate public-private partnerships (PPPs) and secure government buy-in for large-scale projects.</li>
                <li>Engage communities to secure a social licence to operate and build local support for projects.</li>
              </ul>
            </div>
          </article>
          <article className="sv-detail mk-reveal" id="deals">
            <h3>Deal sourcing and structuring</h3>
            <div>
              <p>
                We identify high-impact investment opportunities through our local relationships, and bring investors and projects together
                with a structured, tailored approach:
              </p>
              <ul className="tick">
                <li>Sourcing projects with significant social, environmental and financial returns.</li>
                <li>
                  Structuring each investment to fit the project, using blended finance, impact bonds and other funding mechanisms to meet
                  local and investor requirements.
                </li>
                <li>
                  Syndicating opportunities through partnerships with DFIs, sovereign wealth funds and private investors to increase project
                  capital.
                </li>
              </ul>
            </div>
          </article>
          <article className="sv-detail mk-reveal" id="funding">
            <h3>Funding access</h3>
            <div>
              <p>We connect local stakeholders and projects to the funding streams that suit them:</p>
              <ul className="sv-chips">
                <li>Development finance institutions (DFIs)</li>
                <li>Sovereign wealth funds</li>
                <li>Multilateral banks</li>
                <li>Impact investors</li>
                <li>Climate and infrastructure funds</li>
              </ul>
            </div>
          </article>
          <article className="sv-detail mk-reveal" id="risk">
            <h3>Risk management and de-risking</h3>
            <div>
              <p>
                Africa&rsquo;s diverse markets pose particular challenges for investors, including environmental and social risk, political
                instability, currency volatility and regulatory risk. We de-risk these investments by:
              </p>
              <ul className="tick">
                <li>Conducting comprehensive risk assessments across the political, financial, social and environmental landscape.</li>
                <li>
                  Developing mitigation strategies that draw on our knowledge of local regulations and market conditions to protect both
                  investors and communities.
                </li>
                <li>
                  Arranging cover against risks such as currency and political instability, using de-risking mechanisms such as guarantees,
                  political risk insurance and hedging from specialist providers.
                </li>
              </ul>
            </div>
          </article>
          <article className="sv-detail mk-reveal" id="impact">
            <h3>Impact measurement and reporting</h3>
            <div>
              <p>
                We make sure every project aligns with local development goals and with international standards for impact and ESG
                compliance, and guide clients through impact assessment and reporting:
              </p>
              <ul className="tick">
                <li>Developing impact frameworks that measure the social, environmental and economic outcomes of investments.</li>
                <li>
                  Ensuring projects meet DFI requirements, including impact verification and compliance with environmental and social risk
                  guidelines such as the IFC Performance Standards and the Equator Principles.
                </li>
                <li>
                  Providing comprehensive reporting to stakeholders, investors and regulators so projects remain accountable and
                  transparent.
                </li>
              </ul>
            </div>
          </article>
          <article className="sv-detail mk-reveal" id="execution">
            <h3>Ongoing stakeholder liaison and project execution</h3>
            <div>
              <p>
                Our hands-on approach continues throughout the project lifecycle, so the project is delivered and stakeholders stay aligned.
                We:
              </p>
              <ul className="tick">
                <li>Coordinate with local authorities, businesses and communities for smooth execution.</li>
                <li>Handle regulatory compliance and facilitate approvals.</li>
                <li>Provide project management support to keep the project on track, from initial concept to final completion.</li>
              </ul>
            </div>
          </article>
        </div>
      </section>
      <SectorFocus />
      <section id="advisory">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Advisory services</p>
            <h2>Strategic advice for investors and governments</h2>
            <p>Alongside our hands-on project services, we advise investors and local governments on strategy.</p>
          </div>
          <div className="sv-adv">
            <article className="sv-card mk-reveal" style={{ "--i": "0" }}>
              <h3>Investment strategy development</h3>
              <p>
                Helping clients define their investment goals in Africa, with market insight and guidance on the best sectors and projects
                to invest in.
              </p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "1" }}>
              <h3>Local market entry</h3>
              <p>
                Advising on entry strategy and on navigating the regulatory environment, local partnerships and the financial landscape in
                Africa.
              </p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "2" }}>
              <h3>M&amp;A advisory</h3>
              <p>Helping clients identify and execute strategic acquisitions and partnerships in high-growth African sectors.</p>
            </article>
            <article className="sv-card mk-reveal" style={{ "--i": "3" }}>
              <h3>Governance and policy advisory</h3>
              <p>Advising governments on policy development, regulatory frameworks and creating investment-friendly environments.</p>
            </article>
          </div>
          <div className="sv-band">
            <div>
              <p className="eyebrow">Have a project in mind?</p>
              <h2>Tell us where it stands and we will map the route to financial close.</h2>
            </div>
            <div className="cta-row">
              <Link className="btn btn-primary" to="/onboarding">
                Start client onboarding
              </Link>
              <Link className="btn btn-ghost" to="/contact">
                Talk to us
              </Link>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
