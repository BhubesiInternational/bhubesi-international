export const COMPANY_FIELDS = [
  { key: "legal_name", label: "Registered legal name", placeholder: "Meritus International (Pty) Ltd" },
  { key: "trading_name", label: "Trading name" },
  { key: "registration_number", label: "Registration number", placeholder: "2014/155177/07" },
  { key: "date_registered", label: "Date registered", type: "date" },
  { key: "sector", label: "Sector" },
  { key: "bbbee_level", label: "B-BBEE level" },
  { key: "employees", label: "Employees" },
  { key: "annual_turnover", label: "Annual turnover (ZAR)" },
  { key: "website", label: "Website" },
  { key: "registered_address", label: "Registered address", textarea: true, span: 2 },
  { key: "operating_address", label: "Operating address", textarea: true, span: 2 },
  {
    key: "company_summary",
    label: "Company profile",
    textarea: true,
    span: 2,
    placeholder: "What the company does, its track record and the mandate it is seeking",
  },
];

export const OWNERSHIP_FIELDS = [
  { key: "shareholder", label: "Shareholder" },
  { key: "registration", label: "ID / registration no." },
  { key: "percentage", label: "Shareholding %" },
  { key: "role", label: "Role" },
];

export const CONTACT_FIELDS = [
  { key: "name", label: "Full name" },
  { key: "role", label: "Position" },
  { key: "email", label: "Email" },
  { key: "phone", label: "Phone" },
];

export const PROJECT_FIELDS = [
  { key: "name", label: "Project" },
  { key: "client_name", label: "Client / sponsor" },
  { key: "value", label: "Value (ZAR)" },
  { key: "year", label: "Year" },
  { key: "status", label: "Status" },
  { key: "description", label: "Description", textarea: true, span: 2 },
];

export const STAKEHOLDER_FIELDS = [
  { key: "name", label: "Stakeholder" },
  { key: "relationship", label: "Relationship" },
  { key: "interest", label: "Interest / influence", textarea: true, span: 2 },
];

export const RISK_FIELDS = [
  { key: "description", label: "Risk", textarea: true, span: 2 },
  { key: "category", label: "Category" },
  { key: "likelihood", label: "Likelihood" },
  { key: "impact", label: "Impact" },
  { key: "mitigation", label: "Mitigation", textarea: true, span: 2 },
];

export const CONFLICT_FIELDS = [
  { key: "party", label: "Party" },
  { key: "nature", label: "Nature of the conflict", textarea: true, span: 2 },
  { key: "mitigation", label: "Mitigation", textarea: true, span: 2 },
];

export const ONBOARDING_STEPS = [
  {
    key: "company",
    label: "Company profile",
    kind: "fields",
    fields: COMPANY_FIELDS,
    blurb: "Statutory details, scale and what the entity does.",
  },
  {
    key: "ownership",
    label: "Ownership",
    kind: "repeatable",
    fields: OWNERSHIP_FIELDS,
    itemLabel: "Shareholder",
    addLabel: "Add shareholder",
    blurb: "Every shareholder and their percentage of the entity.",
  },
  {
    key: "contacts",
    label: "Key contacts",
    kind: "repeatable",
    fields: CONTACT_FIELDS,
    itemLabel: "Contact",
    addLabel: "Add contact",
    blurb: "Who Tshusumetso deals with day to day.",
  },
  {
    key: "projects",
    label: "Project portfolio",
    kind: "repeatable",
    fields: PROJECT_FIELDS,
    itemLabel: "Project",
    addLabel: "Add project",
    blurb: "Delivered and current projects that evidence capability.",
  },
  {
    key: "stakeholders",
    label: "Stakeholders",
    kind: "repeatable",
    fields: STAKEHOLDER_FIELDS,
    itemLabel: "Stakeholder",
    addLabel: "Add stakeholder",
    blurb: "Parties with an interest in the mandate.",
  },
  {
    key: "risks",
    label: "Risks",
    kind: "repeatable",
    fields: RISK_FIELDS,
    itemLabel: "Risk",
    addLabel: "Add risk",
    blurb: "Known risks and how each is mitigated.",
  },
  {
    key: "conflicts",
    label: "Conflicts",
    kind: "repeatable",
    fields: CONFLICT_FIELDS,
    itemLabel: "Conflict",
    addLabel: "Add conflict",
    blurb: "Declare any actual or potential conflict of interest.",
  },
  { key: "review", label: "Review & submit", kind: "review", blurb: "Check the pack and submit it to Tshusumetso." },
];

export const BLANK_ONBOARDING = {
  legal_name: "",
  trading_name: "",
  registration_number: "",
  date_registered: "",
  sector: "",
  bbbee_level: "",
  registered_address: "",
  operating_address: "",
  website: "",
  employees: "",
  annual_turnover: "",
  company_summary: "",
  ownership: [],
  contacts: [],
  projects: [],
  stakeholders: [],
  risks: [],
  conflicts: [],
};

export function buildOnboardingState(record) {
  const state = { ...BLANK_ONBOARDING };
  if (!record) return state;
  for (const key of Object.keys(BLANK_ONBOARDING)) {
    const value = record[key];
    if (Array.isArray(BLANK_ONBOARDING[key])) state[key] = Array.isArray(value) ? value : [];
    else state[key] = value ?? "";
  }
  return state;
}