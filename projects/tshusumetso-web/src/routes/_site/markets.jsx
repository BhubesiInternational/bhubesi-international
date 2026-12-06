import { Link, createFileRoute } from "@tanstack/react-router";
import { pageHead } from "@/site/company";
import marketsScript from "@/site/legacy/markets";
import { useLegacy } from "@/site/useLegacy";

export const Route = createFileRoute("/_site/markets")({
  head: () =>
    pageHead({
      title: "Markets | Tshusumetso",
      description:
        "Financial headlines and market indicators for infrastructure and ESG-aligned investors in Africa: rand exchange rates, gold, silver and curated news.",
      path: "/markets",
    }),
  component: MarketsPage,
});

function MarketsPage() {
  useLegacy(marketsScript);
  return (
    <>
      <section className="page-hero mk-hero">
        <img className="mk-herobg" src="/assets/img/markets/hero.svg" alt="" width="1600" height="560" fetchPriority="high" />
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Markets</p>
            <h1>The financial picture, at a glance.</h1>
            <p>
              Headlines from publishers we follow and a handful of indicators that matter to infrastructure and ESG-aligned investment in
              Africa. It refreshes by itself, so you can check it before a meeting.
            </p>
          </div>
        </div>
      </section>
      <div className="mk-ticker" id="mk-ticker" aria-hidden="true">
        <div className="mk-track" id="mk-track"></div>
      </div>
      <section style={{ paddingTop: "28px" }}>
        <div className="wrap">
          <div className="mk-status" id="mk-status" role="status" aria-live="polite">
            <i className="mk-dot" aria-hidden="true"></i>
            <span id="mk-statustext">Loading the latest figures…</span>
          </div>
          <div className="sec-head">
            <p className="eyebrow">Indicators</p>
            <h2>Index</h2>
          </div>
          <div className="mk-grid" id="mk-indicators" aria-live="polite">
            <article className="mk-tile mk-skel">
              <span className="mk-lbl">Rand per US dollar</span>
              <span className="mk-val">–</span>
            </article>
            <article className="mk-tile mk-skel">
              <span className="mk-lbl">Rand per euro</span>
              <span className="mk-val">–</span>
            </article>
            <article className="mk-tile mk-skel">
              <span className="mk-lbl">Rand per pound</span>
              <span className="mk-val">–</span>
            </article>
            <article className="mk-tile mk-skel">
              <span className="mk-lbl">Gold</span>
              <span className="mk-val">–</span>
            </article>
          </div>
          <p className="fine mk-note" id="mk-fxnote">
            Exchange rates are daily reference rates drawn from central bank sources, not live dealing prices. Gold and silver are
            indicative mid-market prices per troy ounce, converted to rand using the same rates. JSE index levels and carbon credit prices
            are licensed data and are not shown here.
          </p>
          <div className="sec-head" style={{ marginTop: "56px" }}>
            <p className="eyebrow">Themes</p>
            <h2>What moves the deals we structure</h2>
          </div>
          <div className="mk-themes">
            <article className="mk-theme mk-reveal" style={{ "--i": "0" }}>
              <div className="mk-img">
                <img src="/assets/img/markets/solar.svg" alt="" width="800" height="520" loading="lazy" />
                <span className="mk-chip">Energy</span>
              </div>
              <div className="mk-body">
                <h3>Solar and storage</h3>
                <p>Daily-cycle power that is reshaping project finance across the continent.</p>
              </div>
            </article>
            <article className="mk-theme mk-reveal" style={{ "--i": "1" }}>
              <div className="mk-img">
                <img src="/assets/img/markets/wind.svg" alt="" width="800" height="520" loading="lazy" />
                <span className="mk-chip">Energy</span>
              </div>
              <div className="mk-body">
                <h3>Wind</h3>
                <p>Utility-scale wind and the grid links it depends on.</p>
              </div>
            </article>
            <article className="mk-theme mk-reveal" style={{ "--i": "2" }}>
              <div className="mk-img">
                <img src="/assets/img/markets/water.svg" alt="" width="800" height="520" loading="lazy" />
                <span className="mk-chip">Infrastructure</span>
              </div>
              <div className="mk-body">
                <h3>Water and hydro</h3>
                <p>Dams, bulk water and the infrastructure that keeps cities running.</p>
              </div>
            </article>
            <article className="mk-theme mk-reveal" style={{ "--i": "3" }}>
              <div className="mk-img">
                <img src="/assets/img/markets/metals.svg" alt="" width="800" height="520" loading="lazy" />
                <span className="mk-chip">Resources</span>
              </div>
              <div className="mk-body">
                <h3>Metals and minerals</h3>
                <p>Gold, platinum group metals and the critical minerals behind the energy transition.</p>
              </div>
            </article>
            <article className="mk-theme mk-reveal" style={{ "--i": "4" }}>
              <div className="mk-img">
                <img src="/assets/img/markets/acacia.svg" alt="" width="800" height="520" loading="lazy" />
                <span className="mk-chip">ESG</span>
              </div>
              <div className="mk-body">
                <h3>Carbon and nature</h3>
                <p>Credits, land and the ESG rules that decide what gets funded.</p>
              </div>
            </article>
            <article className="mk-theme mk-reveal" style={{ "--i": "5" }}>
              <div className="mk-img">
                <img src="/assets/img/markets/candles.svg" alt="" width="800" height="520" loading="lazy" />
                <span className="mk-chip">Markets</span>
              </div>
              <div className="mk-body">
                <h3>Currency and rates</h3>
                <p>The rand, interest rates and the cost of capital for every deal.</p>
              </div>
            </article>
          </div>
          <div className="sec-head" style={{ marginTop: "56px" }}>
            <p className="eyebrow">Bulletin board</p>
            <h2>Headlines</h2>
          </div>
          <div className="mk-spot" id="mk-spot" aria-live="off"></div>
          <ul className="mk-news" id="mk-news" aria-live="polite">
            <li className="mk-empty">Loading headlines…</li>
          </ul>
          <p className="fine mk-note">
            Headlines link to the publisher&rsquo;s own website and open in a new tab. We show only the headline, publisher and date, and do
            not control or endorse what is published. Nothing here is investment, legal or tax advice.
          </p>
          <noscript>
            <p className="fine">This page needs JavaScript to show live figures. You can read the publishers directly below.</p>
          </noscript>
          <div className="sec-head" style={{ marginTop: "56px" }}>
            <p className="eyebrow">Sources</p>
            <h2>Where to read more</h2>
          </div>
          <ul className="mk-sources">
            <li>
              <a href="https://www.moneyweb.co.za/" target="_blank" rel="noopener noreferrer">
                Moneyweb
              </a>
              <span>South African markets and business</span>
            </li>
            <li>
              <a href="https://www.dailymaverick.co.za/section/business-maverick/" target="_blank" rel="noopener noreferrer">
                Business Maverick
              </a>
              <span>South African business and economy</span>
            </li>
            <li>
              <a href="https://www.climatechangenews.com/" target="_blank" rel="noopener noreferrer">
                Climate Home News
              </a>
              <span>Climate policy and finance</span>
            </li>
            <li>
              <a href="https://www.carbonbrief.org/" target="_blank" rel="noopener noreferrer">
                Carbon Brief
              </a>
              <span>Climate science and energy policy</span>
            </li>
            <li>
              <a href="https://www.esgtoday.com/" target="_blank" rel="noopener noreferrer">
                ESG Today
              </a>
              <span>ESG and sustainable finance</span>
            </li>
            <li>
              <a href="https://www.resbank.co.za/" target="_blank" rel="noopener noreferrer">
                South African Reserve Bank
              </a>
              <span>Official rates and statistics</span>
            </li>
            <li>
              <a href="https://www.jse.co.za/" target="_blank" rel="noopener noreferrer">
                Johannesburg Stock Exchange
              </a>
              <span>Live JSE indices</span>
            </li>
          </ul>
          <div className="cta-row">
            <Link className="btn btn-primary" to="/contact">
              Talk to us about your project
            </Link>
          </div>
        </div>
      </section>
    </>
  );
}
