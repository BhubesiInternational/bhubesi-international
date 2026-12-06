const SECTIONS = [
  {
    key: "ownership",
    title: "Ownership",
    columns: [
      ["shareholder", "Shareholder"],
      ["registration", "ID / reg no."],
      ["percentage", "%"],
      ["role", "Role"],
    ],
  },
  {
    key: "contacts",
    title: "Key contacts",
    columns: [
      ["name", "Name"],
      ["role", "Position"],
      ["email", "Email"],
      ["phone", "Phone"],
    ],
  },
  {
    key: "projects",
    title: "Project portfolio",
    columns: [
      ["name", "Project"],
      ["client_name", "Client"],
      ["value", "Value"],
      ["year", "Year"],
      ["status", "Status"],
    ],
  },
  {
    key: "stakeholders",
    title: "Stakeholders",
    columns: [
      ["name", "Stakeholder"],
      ["relationship", "Relationship"],
      ["interest", "Interest"],
    ],
  },
  {
    key: "risks",
    title: "Risks",
    columns: [
      ["description", "Risk"],
      ["category", "Category"],
      ["likelihood", "Likelihood"],
      ["impact", "Impact"],
      ["mitigation", "Mitigation"],
    ],
  },
  {
    key: "conflicts",
    title: "Conflicts",
    columns: [
      ["party", "Party"],
      ["nature", "Nature"],
      ["mitigation", "Mitigation"],
    ],
  },
];

const PROFILE = [
  ["legal_name", "Registered legal name"],
  ["trading_name", "Trading name"],
  ["registration_number", "Registration number"],
  ["date_registered", "Date registered"],
  ["sector", "Sector"],
  ["bbbee_level", "B-BBEE level"],
  ["employees", "Employees"],
  ["annual_turnover", "Annual turnover"],
  ["website", "Website"],
  ["registered_address", "Registered address"],
  ["operating_address", "Operating address"],
  ["company_summary", "Company profile"],
];

export default function OnboardingSummary({ onboarding }) {
  if (!onboarding) {
    return (
      <p className="rounded-md border border-dashed border-[#CBD5E1] bg-[#F4F7FA] px-4 py-6 text-center text-sm text-[#64748B]">
        The client has not started the onboarding form yet.
      </p>
    );
  }

  return (
    <div className="space-y-5">
      <dl className="grid gap-x-6 gap-y-3 sm:grid-cols-2">
        {PROFILE.filter(([key]) => onboarding[key]).map(([key, label]) => (
          <div key={key}>
            <dt className="font-mono text-[10px] uppercase tracking-[0.12em] text-[#94A3B8]">{label}</dt>
            <dd className="mt-0.5 whitespace-pre-line text-sm text-foreground">{onboarding[key]}</dd>
          </div>
        ))}
      </dl>

      {SECTIONS.map((section) => {
        const rows = Array.isArray(onboarding[section.key]) ? onboarding[section.key] : [];
        if (!rows.length) return null;
        return (
          <div key={section.key}>
            <p className="label-mono mb-2 text-[10px]">{section.title}</p>
            <div className="overflow-x-auto rounded-md border border-[#E2E8F0]">
              <table className="w-full min-w-[520px] text-left text-sm">
                <thead className="bg-[#F4F7FA]">
                  <tr>
                    {section.columns.map(([key, label]) => (
                      <th
                        key={key}
                        className="whitespace-nowrap px-3 py-2 font-mono text-[10px] uppercase tracking-[0.1em] text-[#64748B]"
                      >
                        {label}
                      </th>
                    ))}
                  </tr>
                </thead>
                <tbody className="divide-y divide-[#E2E8F0]">
                  {rows.map((row, index) => (
                    <tr key={index}>
                      {section.columns.map(([key]) => (
                        <td key={key} className="px-3 py-2 align-top text-[#334155]">
                          {row[key] || "—"}
                        </td>
                      ))}
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        );
      })}
    </div>
  );
}