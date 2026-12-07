  <div class="wrap ob-hero">
    <p class="eyebrow">Client onboarding</p>
    <h1>Let's get your engagement started.</h1>
    <p class="lede">Please complete this form so we can onboard you properly. It takes about ten minutes. Fields marked <span class="req" aria-hidden="true">*</span> are required.</p>
    <p class="lede" style="font-size:15px">Already a client? <a href="/portal">Sign in to the client portal</a> to follow your application. Need help completing it? Email <a href="mailto:info@tshusumetso.com">info@tshusumetso.com</a> or call <a href="tel:+27817641892">+27 81 764 1892</a>.</p>
  </div>

  <div class="wrap ob">
    <aside class="ob-nav" aria-label="Form sections">
      <ol>
        <li><a href="#s1" data-s="s1">Client information</a></li>
        <li><a href="#s2" data-s="s2">Engagement scope</a></li>
        <li><a href="#s3" data-s="s3">FICA / KYC documents</a></li>
        <li><a href="#s4" data-s="s4">Engagement terms</a></li>
        <li><a href="#s5" data-s="s5">Consent and sign-off</a></li>
      </ol>
    </aside>

    <form id="onboard" action="/onboarding.php" method="post" novalidate>
      <fieldset class="ob-sec" id="s1">
        <legend>Client information</legend>
        <div class="f full"><span class="lab" id="et-l">Who is the client? <span class="req" aria-hidden="true">*</span></span>
          <div class="opts" role="radiogroup" aria-labelledby="et-l"><label class="opt"><input type="radio" name="entity_type" value="Company" required><span>Company</span></label><label class="opt"><input type="radio" name="entity_type" value="Trust"><span>Trust</span></label><label class="opt"><input type="radio" name="entity_type" value="Other entity"><span>Other entity</span></label><label class="opt"><input type="radio" name="entity_type" value="Individual"><span>Individual</span></label></div></div>
        <div class="f"><label for="legal_name"><span id="ln-l">Legal name</span> <span class="req" aria-hidden="true">*</span></label><input id="legal_name" name="legal_name" required maxlength="160" autocomplete="organization"></div>
        <div class="f"><label for="trading_name">Trading name</label><input id="trading_name" name="trading_name" maxlength="160"></div>
        <div class="f" id="reg-f"><label for="reg_number">Registration number <span class="req" aria-hidden="true">*</span></label><input id="reg_number" name="reg_number" maxlength="60"></div>
        <div class="f" id="vat-f"><label for="vat_number">VAT number</label><input id="vat_number" name="vat_number" maxlength="40"></div>
        <div class="f"><label for="physical_address">Physical address <span class="req" aria-hidden="true">*</span></label><textarea id="physical_address" name="physical_address" required maxlength="400" rows="3" autocomplete="street-address"></textarea></div>
        <div class="f"><label for="postal_address">Postal address</label><textarea id="postal_address" name="postal_address" maxlength="400" rows="3"></textarea></div>
        <div class="f"><label for="contact_person">Contact person <span class="req" aria-hidden="true">*</span></label><input id="contact_person" name="contact_person" required maxlength="120" autocomplete="name"></div>
        <div class="f"><label for="position">Position</label><input id="position" name="position" maxlength="120" autocomplete="organization-title"></div>
        <div class="f"><label for="email">Email <span class="req" aria-hidden="true">*</span></label><input id="email" name="email" type="email" required maxlength="160" autocomplete="email"></div>
        <div class="f"><label for="mobile">Mobile <span class="req" aria-hidden="true">*</span></label><input id="mobile" name="mobile" type="tel" required maxlength="40" autocomplete="tel" placeholder="+27 ..."></div>
        <div class="f"><label for="website_url">Website</label><input id="website_url" name="website_url" type="text" inputmode="url" maxlength="160" autocomplete="url" placeholder="www.example.com"></div>
        <div class="f"><label for="industry">Industry of your organisation</label><select id="industry" name="industry"><option value="">Select an industry (optional)</option><optgroup label="Industry (ISIC Rev. 4 sections)"><option>Agriculture, forestry and fishing</option><option>Mining and quarrying</option><option>Manufacturing</option><option>Electricity, gas, steam and air conditioning supply</option><option>Water supply; sewerage, waste management and remediation activities</option><option>Construction</option><option>Wholesale and retail trade; repair of motor vehicles and motorcycles</option><option>Transportation and storage</option><option>Accommodation and food service activities</option><option>Information and communication</option><option>Financial and insurance activities</option><option>Real estate activities</option><option>Professional, scientific and technical activities</option><option>Administrative and support service activities</option><option>Public administration and defence; compulsory social security</option><option>Education</option><option>Human health and social work activities</option><option>Arts, entertainment and recreation</option><option>Other service activities</option><option>Activities of households as employers; undifferentiated goods- and services-producing activities of households for own use</option><option>Activities of extraterritorial organizations and bodies</option></optgroup><option>Other / not listed</option></select><small class="hint">ISIC Rev. 4 (International Standard Industrial Classification) section.</small></div>
        <div class="f full"><label for="referred_by">Referred by</label><input id="referred_by" name="referred_by" maxlength="160"></div>
      </fieldset>

      <fieldset class="ob-sec" id="s2">
        <legend>Engagement scope</legend>
        <div class="f full"><span class="lab" id="sv-l">Services required <span class="req" aria-hidden="true">*</span></span>
          <div class="opts" role="group" aria-labelledby="sv-l" data-group="services"><label class="opt"><input type="checkbox" name="services[]" value="Investment advisory"><span>Investment advisory</span></label><label class="opt"><input type="checkbox" name="services[]" value="ESG advisory"><span>ESG advisory</span></label><label class="opt"><input type="checkbox" name="services[]" value="Project de-risking"><span>Project de-risking</span></label><label class="opt"><input type="checkbox" name="services[]" value="Carbon and climate finance"><span>Carbon and climate finance</span></label><label class="opt"><input type="checkbox" name="services[]" value="Capacity building"><span>Capacity building</span></label></div></div>
        <div class="f"><label for="project_name">Project or business name <span class="req" aria-hidden="true">*</span></label><input id="project_name" name="project_name" required maxlength="160"></div>
        <div class="f"><label for="sector">Project sector <span class="req" aria-hidden="true">*</span></label><select id="sector" name="sector" required><option value="">Select a sector</option><optgroup label="Tshusumetso focus niches: South Africa"><option>Carbon and biodiversity markets</option><option>Water reuse and desalination</option><option>Nature-based solutions for cities</option><option>Bioenergy (biogas and biomass)</option><option>Localised climate resilience</option></optgroup><optgroup label="Tshusumetso focus niches: Lesotho"><option>Micro-hydro power</option><option>Sustainable tourism infrastructure</option><option>Community-managed water systems</option><option>Agri-business development</option></optgroup><optgroup label="Tshusumetso focus niches: Broader Africa"><option>Blue economy projects</option><option>Affordable green housing</option><option>Digital ESG data infrastructure</option><option>Agroforestry and carbon farming</option><option>Waste-to-value projects</option></optgroup><optgroup label="Industry (ISIC Rev. 4 sections)"><option>Agriculture, forestry and fishing</option><option>Mining and quarrying</option><option>Manufacturing</option><option>Electricity, gas, steam and air conditioning supply</option><option>Water supply; sewerage, waste management and remediation activities</option><option>Construction</option><option>Wholesale and retail trade; repair of motor vehicles and motorcycles</option><option>Transportation and storage</option><option>Accommodation and food service activities</option><option>Information and communication</option><option>Financial and insurance activities</option><option>Real estate activities</option><option>Professional, scientific and technical activities</option><option>Administrative and support service activities</option><option>Public administration and defence; compulsory social security</option><option>Education</option><option>Human health and social work activities</option><option>Arts, entertainment and recreation</option><option>Other service activities</option><option>Activities of households as employers; undifferentiated goods- and services-producing activities of households for own use</option><option>Activities of extraterritorial organizations and bodies</option></optgroup><option>Other / not listed</option></select><small class="hint">Pick one of our focus niches if it fits. Otherwise choose the closest ISIC industry section.</small></div>
        <div class="f full" id="sector-o" hidden><label for="sector_other">Please describe the sector</label><input id="sector_other" name="sector_other" maxlength="160"></div>
        <div class="f full"><span class="lab" id="st-l">Project stage <span class="req" aria-hidden="true">*</span></span>
          <div class="opts" role="radiogroup" aria-labelledby="st-l"><label class="opt"><input type="radio" name="project_stage" value="Idea" required><span>Idea</span></label><label class="opt"><input type="radio" name="project_stage" value="Feasibility"><span>Feasibility</span></label><label class="opt"><input type="radio" name="project_stage" value="Pre-financial close"><span>Pre-financial close</span></label><label class="opt"><input type="radio" name="project_stage" value="Operating"><span>Operating</span></label></div></div>
        <div class="f"><label for="funding_amount">Funding sought (amount)</label><input id="funding_amount" name="funding_amount" inputmode="decimal" maxlength="30" placeholder="e.g. 25 000 000"></div>
        <div class="f"><label for="funding_currency">Currency</label><select id="funding_currency" name="funding_currency"><option>ZAR</option><option>USD</option><option>EUR</option><option>GBP</option><option>Other</option></select></div>
        <div class="f full"><span class="lab" id="co-l">Country or countries <span class="req" aria-hidden="true">*</span></span>
          <div class="opts" role="group" aria-labelledby="co-l" data-group="countries"><label class="opt"><input type="checkbox" name="countries[]" value="South Africa"><span>South Africa</span></label><label class="opt"><input type="checkbox" name="countries[]" value="Lesotho"><span>Lesotho</span></label><label class="opt"><input type="checkbox" name="countries[]" value="Eswatini"><span>Eswatini</span></label><label class="opt"><input type="checkbox" name="countries[]" value="Other"><span>Other</span></label></div></div>
        <div class="f full" id="country-o" hidden><label for="country_other">Which other country or countries?</label><input id="country_other" name="country_other" maxlength="160"></div>
        <div class="f"><label for="funders">Intended funders or DFIs, if any</label><input id="funders" name="funders" maxlength="240"></div>
        <div class="f"><label for="timeline">Target timeline</label><input id="timeline" name="timeline" maxlength="160" placeholder="e.g. financial close by Q3 2027"></div>
        <div class="f full"><label for="summary">Short project description (optional)</label><textarea id="summary" name="summary" maxlength="2000" rows="4" placeholder="A few lines on what the project is and where it stands today"></textarea></div>
      </fieldset>

      <fieldset class="ob-sec" id="s3">
        <legend>FICA / KYC documents</legend>
        <p class="sec-note">We are required to identify and verify clients under the Financial Intelligence Centre Act (FICA). Documents must be certified copies where we ask for them. Proof of address must be no older than three months.</p>
        <p class="sec-warn"><b>Do not upload or paste documents here.</b> Tick what you already have ready. After we review this form, we will tell you how to send the documents securely.</p>
        <div id="docs-entity"><h3 class="sub">Companies, trusts and other entities</h3><div class="opts col"><label class="opt"><input type="checkbox" name="docs_entity[]" value="Registration documents (CIPC certificate, trust deed or constitution)"><span>Registration documents (CIPC certificate, trust deed or constitution)</span></label><label class="opt"><input type="checkbox" name="docs_entity[]" value="Directors, trustees or members: IDs or passports"><span>Directors, trustees or members: IDs or passports</span></label><label class="opt"><input type="checkbox" name="docs_entity[]" value="Beneficial owners and controlling persons: IDs and ownership structure"><span>Beneficial owners and controlling persons: IDs and ownership structure</span></label><label class="opt"><input type="checkbox" name="docs_entity[]" value="Proof of registered and operating address"><span>Proof of registered and operating address</span></label><label class="opt"><input type="checkbox" name="docs_entity[]" value="SARS tax number and VAT certificate"><span>SARS tax number and VAT certificate</span></label><label class="opt"><input type="checkbox" name="docs_entity[]" value="Letter or resolution authorising the signatory"><span>Letter or resolution authorising the signatory</span></label><label class="opt"><input type="checkbox" name="docs_entity[]" value="Bank confirmation letter (not older than three months)"><span>Bank confirmation letter (not older than three months)</span></label></div></div>
        <div id="docs-ind" hidden><h3 class="sub">Individuals</h3><div class="opts col"><label class="opt"><input type="checkbox" name="docs_individual[]" value="Certified ID or passport"><span>Certified ID or passport</span></label><label class="opt"><input type="checkbox" name="docs_individual[]" value="Proof of residential address"><span>Proof of residential address</span></label><label class="opt"><input type="checkbox" name="docs_individual[]" value="SARS tax number"><span>SARS tax number</span></label><label class="opt"><input type="checkbox" name="docs_individual[]" value="Proof of source of funds or income"><span>Proof of source of funds or income</span></label><label class="opt"><input type="checkbox" name="docs_individual[]" value="Bank confirmation letter"><span>Bank confirmation letter</span></label></div></div>
      </fieldset>

      <fieldset class="ob-sec" id="s4">
        <legend>Engagement terms summary</legend>
        <ul class="terms">
          <li><b>Fee basis:</b> retainer, success fee or hybrid, as agreed with you in your engagement letter.</li>
          <li><b>Payment terms:</b> invoices are payable within 30 days of the date of invoice, with VAT at 15% where applicable.</li>
          <li><b>Deliverables:</b> milestones and reporting cadence are set out in the engagement letter.</li>
          <li><b>Confidentiality:</b> all client information is kept confidential and used only for the engagement.</li>
          <li><b>Conflicts:</b> Tshusumetso will disclose any actual or potential conflict of interest before work begins.</li>
        </ul>
        <p class="sec-note">This summary is for convenience. The engagement letter or mandate documents control.</p>
        <label class="opt single"><input type="checkbox" name="terms_ack" value="yes" required><span>I have read the engagement terms summary. <span class="req" aria-hidden="true">*</span></span></label>
      </fieldset>

      <fieldset class="ob-sec" id="s5">
        <legend>Consent and sign-off</legend>
        <p class="consent">I confirm that the information I have provided is true and complete. I consent to Tshusumetso processing my personal information to onboard me, meet its legal obligations (including FICA) and deliver the services, in line with the Protection of Personal Information Act (POPIA). I will notify Tshusumetso of any material change to this information.</p>
        <label class="opt single"><input type="checkbox" name="consent" value="yes" required><span>I agree to the statement above and to the <a href="/privacy" target="_blank" rel="noopener">Privacy Policy</a>. <span class="req" aria-hidden="true">*</span></span></label>
        <div class="f"><label for="signature_name">Full name as signature <span class="req" aria-hidden="true">*</span></label><input id="signature_name" name="signature_name" required maxlength="120" autocomplete="name"></div>
        <div class="f"><label for="sign_date">Date</label><input id="sign_date" type="text" readonly tabindex="-1" aria-readonly="true"></div>
        <div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="f full"><button class="btn btn-primary" type="submit" id="ob-submit">Submit onboarding form</button>
        <p class="status" id="ob-status" role="status" aria-live="polite"></p></div>
      </fieldset>
    </form>
  </div>
