import { Link, createFileRoute, useNavigate } from "@tanstack/react-router";
import { pageHead } from "@/site/company";
import onboardingScript from "@/site/legacy/onboarding";
import { useLegacy } from "@/site/useLegacy";
import { sendOnboarding } from "@/site/forms";

export const Route = createFileRoute("/_site/onboarding")({
  head: () =>
    pageHead({
      title: "Client onboarding | Tshusumetso",
      description:
        "Complete the Tshusumetso client onboarding form: client information, engagement scope, FICA and KYC documents, terms and sign-off.",
      path: "/onboarding",
    }),
  component: OnboardingPage,
});

function OnboardingPage() {
  const navigate = useNavigate();
  useLegacy(onboardingScript, {
    submit: sendOnboarding,
    done: (ref) => navigate({ to: "/onboarding/received", search: { ref } }),
  });
  return (
    <>
      <div className="wrap ob-hero">
        <p className="eyebrow">Client onboarding</p>
        <h1>Let's get your engagement started.</h1>
        <p className="lede">
          Please complete this form so we can onboard you properly. It takes about ten minutes. Fields marked{" "}
          <span className="req" aria-hidden="true">
            *
          </span>{" "}
          are required.
        </p>
        <p className="lede" style={{ fontSize: "15px" }}>
          Already a client? <Link to="/portal">Sign in to the client portal</Link> to follow your application. Need help completing it?
          Email <a href="mailto:info@tshusumetso.com">info@tshusumetso.com</a> or call <a href="tel:+27817641892">+27 81 764 1892</a>.
        </p>
      </div>
      <div className="wrap ob">
        <aside className="ob-nav" aria-label="Form sections">
          <ol>
            <li>
              <a href="#s1" data-s="s1">
                Client information
              </a>
            </li>
            <li>
              <a href="#s2" data-s="s2">
                Engagement scope
              </a>
            </li>
            <li>
              <a href="#s3" data-s="s3">
                FICA / KYC documents
              </a>
            </li>
            <li>
              <a href="#s4" data-s="s4">
                Engagement terms
              </a>
            </li>
            <li>
              <a href="#s5" data-s="s5">
                Consent and sign-off
              </a>
            </li>
          </ol>
        </aside>
        <form id="onboard" noValidate>
          <fieldset className="ob-sec" id="s1">
            <legend>Client information</legend>
            <div className="f full">
              <span className="lab" id="et-l">
                Who is the client?{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </span>
              <div className="opts" role="radiogroup" aria-labelledby="et-l">
                <label className="opt">
                  <input type="radio" name="entity_type" value="Company" required />
                  <span>Company</span>
                </label>
                <label className="opt">
                  <input type="radio" name="entity_type" value="Trust" />
                  <span>Trust</span>
                </label>
                <label className="opt">
                  <input type="radio" name="entity_type" value="Other entity" />
                  <span>Other entity</span>
                </label>
                <label className="opt">
                  <input type="radio" name="entity_type" value="Individual" />
                  <span>Individual</span>
                </label>
              </div>
            </div>
            <div className="f">
              <label htmlFor="legal_name">
                <span id="ln-l">Legal name</span>{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="legal_name" name="legal_name" required maxLength="160" autoComplete="organization" />
            </div>
            <div className="f">
              <label htmlFor="trading_name">Trading name</label>
              <input id="trading_name" name="trading_name" maxLength="160" />
            </div>
            <div className="f" id="reg-f">
              <label htmlFor="reg_number">
                Registration number{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="reg_number" name="reg_number" maxLength="60" />
            </div>
            <div className="f" id="vat-f">
              <label htmlFor="vat_number">VAT number</label>
              <input id="vat_number" name="vat_number" maxLength="40" />
            </div>
            <div className="f">
              <label htmlFor="physical_address">
                Physical address{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <textarea
                id="physical_address"
                name="physical_address"
                required
                maxLength="400"
                rows="3"
                autoComplete="street-address"
              ></textarea>
            </div>
            <div className="f">
              <label htmlFor="postal_address">Postal address</label>
              <textarea id="postal_address" name="postal_address" maxLength="400" rows="3"></textarea>
            </div>
            <div className="f">
              <label htmlFor="contact_person">
                Contact person{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="contact_person" name="contact_person" required maxLength="120" autoComplete="name" />
            </div>
            <div className="f">
              <label htmlFor="position">Position</label>
              <input id="position" name="position" maxLength="120" autoComplete="organization-title" />
            </div>
            <div className="f">
              <label htmlFor="email">
                Email{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="email" name="email" type="email" required maxLength="160" autoComplete="email" />
            </div>
            <div className="f">
              <label htmlFor="mobile">
                Mobile{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="mobile" name="mobile" type="tel" required maxLength="40" autoComplete="tel" placeholder="+27 ..." />
            </div>
            <div className="f">
              <label htmlFor="website_url">Website</label>
              <input
                id="website_url"
                name="website_url"
                type="text"
                inputMode="url"
                maxLength="160"
                autoComplete="url"
                placeholder="www.example.com"
              />
            </div>
            <div className="f">
              <label htmlFor="industry">Industry of your organisation</label>
              <select id="industry" name="industry">
                <option value="">Select an industry (optional)</option>
                <optgroup label="Industry (ISIC Rev. 4 sections)">
                  <option>Agriculture, forestry and fishing</option>
                  <option>Mining and quarrying</option>
                  <option>Manufacturing</option>
                  <option>Electricity, gas, steam and air conditioning supply</option>
                  <option>Water supply; sewerage, waste management and remediation activities</option>
                  <option>Construction</option>
                  <option>Wholesale and retail trade; repair of motor vehicles and motorcycles</option>
                  <option>Transportation and storage</option>
                  <option>Accommodation and food service activities</option>
                  <option>Information and communication</option>
                  <option>Financial and insurance activities</option>
                  <option>Real estate activities</option>
                  <option>Professional, scientific and technical activities</option>
                  <option>Administrative and support service activities</option>
                  <option>Public administration and defence; compulsory social security</option>
                  <option>Education</option>
                  <option>Human health and social work activities</option>
                  <option>Arts, entertainment and recreation</option>
                  <option>Other service activities</option>
                  <option>
                    Activities of households as employers; undifferentiated goods- and services-producing activities of households for own
                    use
                  </option>
                  <option>Activities of extraterritorial organizations and bodies</option>
                </optgroup>
                <option>Other / not listed</option>
              </select>
              <small className="hint">ISIC Rev. 4 (International Standard Industrial Classification) section.</small>
            </div>
            <div className="f full">
              <label htmlFor="referred_by">Referred by</label>
              <input id="referred_by" name="referred_by" maxLength="160" />
            </div>
          </fieldset>
          <fieldset className="ob-sec" id="s2">
            <legend>Engagement scope</legend>
            <div className="f full">
              <span className="lab" id="sv-l">
                Services required{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </span>
              <div className="opts" role="group" aria-labelledby="sv-l" data-group="services">
                <label className="opt">
                  <input type="checkbox" name="services[]" value="Investment advisory" />
                  <span>Investment advisory</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="services[]" value="ESG advisory" />
                  <span>ESG advisory</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="services[]" value="Project de-risking" />
                  <span>Project de-risking</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="services[]" value="Carbon and climate finance" />
                  <span>Carbon and climate finance</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="services[]" value="Capacity building" />
                  <span>Capacity building</span>
                </label>
              </div>
            </div>
            <div className="f">
              <label htmlFor="project_name">
                Project or business name{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="project_name" name="project_name" required maxLength="160" />
            </div>
            <div className="f">
              <label htmlFor="sector">
                Project sector{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <select id="sector" name="sector" required>
                <option value="">Select a sector</option>
                <optgroup label="Tshusumetso focus niches: South Africa">
                  <option>Carbon and biodiversity markets</option>
                  <option>Water reuse and desalination</option>
                  <option>Nature-based solutions for cities</option>
                  <option>Bioenergy (biogas and biomass)</option>
                  <option>Localised climate resilience</option>
                </optgroup>
                <optgroup label="Tshusumetso focus niches: Lesotho">
                  <option>Micro-hydro power</option>
                  <option>Sustainable tourism infrastructure</option>
                  <option>Community-managed water systems</option>
                  <option>Agri-business development</option>
                </optgroup>
                <optgroup label="Tshusumetso focus niches: Broader Africa">
                  <option>Blue economy projects</option>
                  <option>Affordable green housing</option>
                  <option>Digital ESG data infrastructure</option>
                  <option>Agroforestry and carbon farming</option>
                  <option>Waste-to-value projects</option>
                </optgroup>
                <optgroup label="Industry (ISIC Rev. 4 sections)">
                  <option>Agriculture, forestry and fishing</option>
                  <option>Mining and quarrying</option>
                  <option>Manufacturing</option>
                  <option>Electricity, gas, steam and air conditioning supply</option>
                  <option>Water supply; sewerage, waste management and remediation activities</option>
                  <option>Construction</option>
                  <option>Wholesale and retail trade; repair of motor vehicles and motorcycles</option>
                  <option>Transportation and storage</option>
                  <option>Accommodation and food service activities</option>
                  <option>Information and communication</option>
                  <option>Financial and insurance activities</option>
                  <option>Real estate activities</option>
                  <option>Professional, scientific and technical activities</option>
                  <option>Administrative and support service activities</option>
                  <option>Public administration and defence; compulsory social security</option>
                  <option>Education</option>
                  <option>Human health and social work activities</option>
                  <option>Arts, entertainment and recreation</option>
                  <option>Other service activities</option>
                  <option>
                    Activities of households as employers; undifferentiated goods- and services-producing activities of households for own
                    use
                  </option>
                  <option>Activities of extraterritorial organizations and bodies</option>
                </optgroup>
                <option>Other / not listed</option>
              </select>
              <small className="hint">Pick one of our focus niches if it fits. Otherwise choose the closest ISIC industry section.</small>
            </div>
            <div className="f full" id="sector-o" hidden>
              <label htmlFor="sector_other">Please describe the sector</label>
              <input id="sector_other" name="sector_other" maxLength="160" />
            </div>
            <div className="f full">
              <span className="lab" id="st-l">
                Project stage{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </span>
              <div className="opts" role="radiogroup" aria-labelledby="st-l">
                <label className="opt">
                  <input type="radio" name="project_stage" value="Idea" required />
                  <span>Idea</span>
                </label>
                <label className="opt">
                  <input type="radio" name="project_stage" value="Feasibility" />
                  <span>Feasibility</span>
                </label>
                <label className="opt">
                  <input type="radio" name="project_stage" value="Pre-financial close" />
                  <span>Pre-financial close</span>
                </label>
                <label className="opt">
                  <input type="radio" name="project_stage" value="Operating" />
                  <span>Operating</span>
                </label>
              </div>
            </div>
            <div className="f">
              <label htmlFor="funding_amount">Funding sought (amount)</label>
              <input id="funding_amount" name="funding_amount" inputMode="decimal" maxLength="30" placeholder="e.g. 25 000 000" />
            </div>
            <div className="f">
              <label htmlFor="funding_currency">Currency</label>
              <select id="funding_currency" name="funding_currency">
                <option>ZAR</option>
                <option>USD</option>
                <option>EUR</option>
                <option>GBP</option>
                <option>Other</option>
              </select>
            </div>
            <div className="f full">
              <span className="lab" id="co-l">
                Country or countries{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </span>
              <div className="opts" role="group" aria-labelledby="co-l" data-group="countries">
                <label className="opt">
                  <input type="checkbox" name="countries[]" value="South Africa" />
                  <span>South Africa</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="countries[]" value="Lesotho" />
                  <span>Lesotho</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="countries[]" value="Eswatini" />
                  <span>Eswatini</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="countries[]" value="Other" />
                  <span>Other</span>
                </label>
              </div>
            </div>
            <div className="f full" id="country-o" hidden>
              <label htmlFor="country_other">Which other country or countries?</label>
              <input id="country_other" name="country_other" maxLength="160" />
            </div>
            <div className="f">
              <label htmlFor="funders">Intended funders or DFIs, if any</label>
              <input id="funders" name="funders" maxLength="240" />
            </div>
            <div className="f">
              <label htmlFor="timeline">Target timeline</label>
              <input id="timeline" name="timeline" maxLength="160" placeholder="e.g. financial close by Q3 2027" />
            </div>
            <div className="f full">
              <label htmlFor="summary">Short project description (optional)</label>
              <textarea
                id="summary"
                name="summary"
                maxLength="2000"
                rows="4"
                placeholder="A few lines on what the project is and where it stands today"
              ></textarea>
            </div>
          </fieldset>
          <fieldset className="ob-sec" id="s3">
            <legend>FICA / KYC documents</legend>
            <p className="sec-note">
              We are required to identify and verify clients under the Financial Intelligence Centre Act (FICA). Documents must be certified
              copies where we ask for them. Proof of address must be no older than three months.
            </p>
            <p className="sec-warn">
              <b>Do not upload or paste documents here.</b> Tick what you already have ready. After we review this form, we will tell you
              how to send the documents securely.
            </p>
            <div id="docs-entity">
              <h3 className="sub">Companies, trusts and other entities</h3>
              <div className="opts col">
                <label className="opt">
                  <input
                    type="checkbox"
                    name="docs_entity[]"
                    value="Registration documents (CIPC certificate, trust deed or constitution)"
                  />
                  <span>Registration documents (CIPC certificate, trust deed or constitution)</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_entity[]" value="Directors, trustees or members: IDs or passports" />
                  <span>Directors, trustees or members: IDs or passports</span>
                </label>
                <label className="opt">
                  <input
                    type="checkbox"
                    name="docs_entity[]"
                    value="Beneficial owners and controlling persons: IDs and ownership structure"
                  />
                  <span>Beneficial owners and controlling persons: IDs and ownership structure</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_entity[]" value="Proof of registered and operating address" />
                  <span>Proof of registered and operating address</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_entity[]" value="SARS tax number and VAT certificate" />
                  <span>SARS tax number and VAT certificate</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_entity[]" value="Letter or resolution authorising the signatory" />
                  <span>Letter or resolution authorising the signatory</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_entity[]" value="Bank confirmation letter (not older than three months)" />
                  <span>Bank confirmation letter (not older than three months)</span>
                </label>
              </div>
            </div>
            <div id="docs-ind" hidden>
              <h3 className="sub">Individuals</h3>
              <div className="opts col">
                <label className="opt">
                  <input type="checkbox" name="docs_individual[]" value="Certified ID or passport" />
                  <span>Certified ID or passport</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_individual[]" value="Proof of residential address" />
                  <span>Proof of residential address</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_individual[]" value="SARS tax number" />
                  <span>SARS tax number</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_individual[]" value="Proof of source of funds or income" />
                  <span>Proof of source of funds or income</span>
                </label>
                <label className="opt">
                  <input type="checkbox" name="docs_individual[]" value="Bank confirmation letter" />
                  <span>Bank confirmation letter</span>
                </label>
              </div>
            </div>
          </fieldset>
          <fieldset className="ob-sec" id="s4">
            <legend>Engagement terms summary</legend>
            <ul className="terms">
              <li>
                <b>Fee basis:</b> retainer, success fee or hybrid, as agreed with you in your engagement letter.
              </li>
              <li>
                <b>Payment terms:</b> invoices are payable within 30 days of the date of invoice, with VAT at 15% where applicable.
              </li>
              <li>
                <b>Deliverables:</b> milestones and reporting cadence are set out in the engagement letter.
              </li>
              <li>
                <b>Confidentiality:</b> all client information is kept confidential and used only for the engagement.
              </li>
              <li>
                <b>Conflicts:</b> Tshusumetso will disclose any actual or potential conflict of interest before work begins.
              </li>
            </ul>
            <p className="sec-note">This summary is for convenience. The engagement letter or mandate documents control.</p>
            <label className="opt single">
              <input type="checkbox" name="terms_ack" value="yes" required />
              <span>
                I have read the engagement terms summary.{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </span>
            </label>
          </fieldset>
          <fieldset className="ob-sec" id="s5">
            <legend>Consent and sign-off</legend>
            <p className="consent">
              I confirm that the information I have provided is true and complete. I consent to Tshusumetso processing my personal
              information to onboard me, meet its legal obligations (including FICA) and deliver the services, in line with the Protection
              of Personal Information Act (POPIA). I will notify Tshusumetso of any material change to this information.
            </p>
            <label className="opt single">
              <input type="checkbox" name="consent" value="yes" required />
              <span>
                I agree to the statement above and to the{" "}
                <Link to="/privacy" target="_blank" rel="noopener">
                  Privacy Policy
                </Link>
                .{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </span>
            </label>
            <div className="f">
              <label htmlFor="signature_name">
                Full name as signature{" "}
                <span className="req" aria-hidden="true">
                  *
                </span>
              </label>
              <input id="signature_name" name="signature_name" required maxLength="120" autoComplete="name" />
            </div>
            <div className="f">
              <label htmlFor="sign_date">Date</label>
              <input id="sign_date" type="text" readOnly tabIndex="-1" aria-readonly="true" />
            </div>
            <div className="hp" aria-hidden="true">
              <label>
                Leave this empty
                <input type="text" name="website" tabIndex="-1" autoComplete="off" />
              </label>
            </div>
            <div className="f full">
              <button className="btn btn-primary" type="submit" id="ob-submit">
                Submit onboarding form
              </button>
              <p className="status" id="ob-status" role="status" aria-live="polite"></p>
            </div>
          </fieldset>
        </form>
      </div>
    </>
  );
}
