import { Link, createFileRoute } from "@tanstack/react-router";
import { pageHead } from "@/site/company";

export const Route = createFileRoute("/_site/about")({
  head: () =>
    pageHead({
      title: "About Tshusumetso | Leadership and company details",
      description:
        "Meet the leadership of Tshusumetso, who structure capital for infrastructure and ESG-aligned projects across Africa, and see our company details.",
      path: "/about",
    }),
  component: AboutPage,
});

function AboutPage() {
  return (
    <>
      <section className="page-hero">
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">About</p>
            <h1>Structuring capital so African projects get built.</h1>
            <p>
              Tshusumetso connects global investors and development funders with infrastructure and ESG-aligned projects across Africa, and
              structures the capital so those projects get built. In advisory, people are the product, so here is who you will work with.
            </p>
          </div>
        </div>
      </section>
      <section style={{ paddingTop: "0" }}>
        <div className="wrap">
          <div className="sec-head">
            <p className="eyebrow">Leadership</p>
            <h2>The people behind the structure</h2>
          </div>
          <article className="bio" id="princess">
            <img src="/assets/img/portrait-princess-ndobe.jpg" alt="Princess Mmakosi Ndobe" width="800" height="1000" loading="lazy" />
            <div>
              <h3>Princess Mmakosi Ndobe</h3>
              <p className="role">Chief Executive Officer</p>
              <p>
                Princess Ndobe is a transformative leader with more than 16 years of experience working with some of Africa’s largest
                financial institutions and global stakeholders. Renowned for her innovative approach, she specialises in crafting bold ESG
                frameworks, advancing climate risk governance and turning compliance into opportunities for groundbreaking investment.
              </p>
              <p>
                Her ability to lead high-stakes collaborations with international lenders, investors and regulators has driven the success
                of ambitious sustainability-linked financing initiatives, including funding for transformative projects across Africa and
                work on a sustainability-linked loan of more than $500 million.
              </p>
              <p>
                She holds an MCom in Development Finance from the University of Cape Town Graduate School of Business, a Postgraduate
                Diploma, and a BSc in Life and Environmental Sciences. Through her leadership at Tshusumetso, she is closing infrastructure
                and financing gaps and empowering communities across the continent.
              </p>
              <p>
                <a href="mailto:princess.ndobe@tshusumetso.com">princess.ndobe@tshusumetso.com</a>
              </p>
            </div>
          </article>
          <article className="bio" id="bryan">
            <img src="/assets/img/portrait-bryan-shuping.jpg" alt="Bryan Kgosana Shuping" width="800" height="1000" loading="lazy" />
            <div>
              <h3>Bryan Kgosana Shuping</h3>
              <p className="role">Director</p>
              <p>
                Bryan Shuping has more than 37 years of management experience across the public and private sectors. He holds an MBA from
                Regenesys Business School, a Postgraduate Diploma in Development Finance from the University of Cape Town, a BCom Law degree
                from the University of South Africa, and a University Diploma in Public Administration from the University of Pretoria.
              </p>
              <p>
                He is a Chartered Principal Executive Officer and a Certified Director with the Institute of Directors in South Africa
                (IoDSA). He serves on the board of Summit Group Limited and of The Earth Centre NPC as a non-executive director.
              </p>
              <p>
                <a href="mailto:bryan.shuping@tshusumetso.com">bryan.shuping@tshusumetso.com</a>
              </p>
            </div>
          </article>
          <article className="bio" id="sibusiso">
            <img src="/assets/img/portrait-sibusiso-ntuli.jpg" alt="Sibusiso Ethan Ntuli" width="800" height="1000" loading="lazy" />
            <div>
              <h3>Sibusiso Ethan Ntuli</h3>
              <p className="role">Market Access, Partnerships and Impact Manager</p>
              <p>
                Sibusiso Ethan Ntuli is Tshusumetso&rsquo;s Market Access, Partnerships and Impact Manager. He is also an entrepreneur,
                media strategist and filmmaker based in South Africa, with a background in business operations, project management,
                marketing, business development and media production across hospitality, tourism, healthcare, property, retail and the
                creative industries.
              </p>
              <p>
                At Tshusumetso he opens doors for the projects the firm structures: building the partnerships with investors, funders,
                developers and communities that a deal depends on, getting projects in front of the right markets, and making sure the
                social and environmental impact is planned, measured and credibly told. Princess Ndobe and Bryan Shuping bring the
                development finance, ESG and governance expertise; Sibusiso connects that to the market and to delivery.
              </p>
              <p>
                He is building businesses that create both commercial success and social impact, and is committed to community development
                and to storytelling that helps others.
              </p>
              <p>
                <a href="mailto:sibusiso.ntuli@tshusumetso.com">sibusiso.ntuli@tshusumetso.com</a>
              </p>
            </div>
          </article>
        </div>
      </section>
      <section style={{ paddingTop: "0" }}>
        <div className="wrap">
          <div className="sec-head" style={{ marginTop: "56px" }}>
            <p className="eyebrow">In the office</p>
            <h2>Real people, accountable for every engagement</h2>
            <p>
              You will deal directly with the leadership team, from the first conversation to financial close. Meetings are by appointment
              at our offices in Parktown, Johannesburg.
            </p>
          </div>
          <div className="gallery">
            <figure>
              <img
                src="/assets/img/office-bryan-desk.jpg?v=20261201"
                alt="Bryan Shuping, Director, in the office"
                width="800"
                height="1000"
                loading="lazy"
              />
              <figcaption>
                Bryan Shuping <span>Director</span>
              </figcaption>
            </figure>
            <figure>
              <img
                src="/assets/img/office-princess.jpg?v=20261201"
                alt="Princess Ndobe, Chief Executive Officer, in the office"
                width="800"
                height="1000"
                loading="lazy"
              />
              <figcaption>
                Princess Ndobe <span>Chief Executive Officer</span>
              </figcaption>
            </figure>
            <figure>
              <img
                src="/assets/img/office-sibusiso.jpg?v=20261201"
                alt="Sibusiso Ntuli, Market Access, Partnerships and Impact Manager, in the office"
                width="800"
                height="1000"
                loading="lazy"
              />
              <figcaption>
                Sibusiso Ntuli <span>Market Access, Partnerships and Impact</span>
              </figcaption>
            </figure>
          </div>
          <div className="sec-head">
            <p className="eyebrow">Company details</p>
            <h2>Where to find us</h2>
          </div>
          <dl className="facts">
            <div>
              <dt>Registration number</dt>
              <dd>2024/704201/07</dd>
            </div>
            <div>
              <dt>Address</dt>
              <dd>
                Suite 5 Kopano on Empire
                <br />
                30 Wellington Road, Parktown
                <br />
                Johannesburg, Gauteng, 2193
                <br />
                South Africa
              </dd>
            </div>
            <div>
              <dt>Email</dt>
              <dd>
                <a href="mailto:info@tshusumetso.com">info@tshusumetso.com</a>
              </dd>
            </div>
            <div>
              <dt>Phone</dt>
              <dd>
                Princess Ndobe: <a href="tel:+27817641892">+27 81 764 1892</a>
                <br />
                Bryan Shuping: <a href="tel:+27824583853">+27 82 458 3853</a>
                <br />
                Sibusiso Ntuli: <a href="tel:+27615450332">+27 61 545 0332</a>
              </dd>
            </div>
          </dl>
          <div className="cta-row">
            <Link className="btn btn-primary" to="/onboarding">
              Start client onboarding
            </Link>
            <Link className="btn btn-ghost" to="/contact">
              Contact us
            </Link>
          </div>
        </div>
      </section>
    </>
  );
}
