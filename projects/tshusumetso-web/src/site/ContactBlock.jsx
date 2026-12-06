import { Link } from "@tanstack/react-router";
import { COMPANY, TEAM } from "@/site/company";

// The contact details and enquiry form, on the home page and the contact page. The form is driven by
// src/site/legacy/enquiry.js (the page mounts it) and sent to the submitEnquiry server function.
export function ContactBlock() {
  return (
    <div className="contact">
      <dl className="details" style={{ margin: "0" }}>
        <div>
          <dt>Based in</dt>
          <dd>
            {COMPANY.address.lines.map((line, i) => (
              <span key={line}>
                {i > 0 && <br />}
                {line}
              </span>
            ))}
          </dd>
        </div>
        <div>
          <dt>General enquiries</dt>
          <dd>
            <a href={`mailto:${COMPANY.email}`}>{COMPANY.email}</a>
            <br />
            <a href={`tel:${COMPANY.phone}`}>{COMPANY.phoneDisplay}</a>
          </dd>
        </div>
        {TEAM.map((person) => (
          <div key={person.id}>
            <dt>
              {person.short}, {person.role}
            </dt>
            <dd>
              <a href={`mailto:${person.email}`}>{person.email}</a>
              <br />
              <a href={`tel:${person.phone}`}>{person.phoneDisplay}</a>
            </dd>
          </div>
        ))}
        <div>
          <dt>Creative</dt>
          <dd>
            <a href={`mailto:${COMPANY.creativeEmail}`}>{COMPANY.creativeEmail}</a>
          </dd>
        </div>
      </dl>
      <form id="enquiry">
        <label htmlFor="f-name">
          Your name
          <input id="f-name" name="name" autoComplete="name" placeholder="Full name" required maxLength={120} />
        </label>
        <label htmlFor="f-email">
          Email
          <input id="f-email" name="email" type="email" autoComplete="email" placeholder="you@organisation.com" required maxLength={160} />
        </label>
        <label htmlFor="f-org">
          Organisation
          <input
            id="f-org"
            name="organisation"
            autoComplete="organization"
            placeholder="Fund, developer or government body"
            maxLength={160}
          />
        </label>
        <label htmlFor="f-msg">
          How can we help?
          <textarea
            id="f-msg"
            name="message"
            placeholder="A few lines on the project, the sector and where it is today"
            required
            maxLength={5000}
          />
        </label>
        <div className="hp" aria-hidden="true">
          <label>
            Leave this empty
            <input type="text" name="website" tabIndex={-1} autoComplete="off" />
          </label>
        </div>
        <button className="btn btn-primary" type="submit">
          Send enquiry
        </button>
        <p className="status" id="status" role="status" aria-live="polite" />
        <p className="fine">
          By sending this form you agree to our <Link to="/privacy">Privacy Policy</Link>.
        </p>
      </form>
    </div>
  );
}
