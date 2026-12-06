export function httpError(status, message) {
  return Object.assign(new Error(message), { status });
}

export function roleOf(user) {
  if (!user) return null;
  if (user.role === "admin") return "admin";
  if (user.portal_role === "credit_analyst") return "credit_analyst";
  return "client";
}

export function publicUser(user) {
  return {
    id: user?.id ?? "",
    email: user?.email ?? "",
    full_name: user?.full_name ?? "",
    role: user?.role ?? "user",
    portal_role: user?.portal_role ?? "",
  };
}

export const GATE_NAMES = [
  "Origination",
  "Screening",
  "Pre-feasibility",
  "Feasibility",
  "Structuring",
  "Due diligence",
  "Credit committee",
  "Financial close",
];

export const AGREEMENTS = [
  {
    type: "mutual_nda",
    title: "Mutual non-disclosure agreement",
    term_months: 36,
    confidentiality_years: 5,
    non_circumvention_months: 0,
  },
  {
    type: "non_circumvention",
    title: "Non-circumvention agreement",
    term_months: 36,
    confidentiality_years: 5,
    non_circumvention_months: 24,
  },
];

export function defaultGates() {
  return Array.from({ length: 8 }, (_, i) => ({
    gate: i,
    status: i === 0 ? "active" : "pending",
    notes: "",
    updated_date: "",
  }));
}

export function advanceGates(gates, activeGate) {
  const base = Array.isArray(gates) && gates.length ? gates : defaultGates();
  return base.map((g) => ({
    ...g,
    status: g.gate < activeGate ? "complete" : g.gate === activeGate ? "active" : "pending",
  }));
}

export async function listAll(db, name, query = {}, options = { limit: 200 }) {
  const res = await db.entities[name].filter(query, options);
  return Array.isArray(res) ? res : res?.items ?? [];
}

export async function getOne(db, name, query) {
  const rows = await listAll(db, name, query, { limit: 1 });
  return rows[0] ?? null;
}

export async function logActivity(db, { clientId, user, role, action, detail }) {
  await db.entities.PortalActivity.create({
    client_id: clientId || "",
    actor_email: user?.email || "",
    actor_name: user?.full_name || "",
    actor_role: role || "client",
    action,
    detail: detail || "",
  });
}

export function isClientOwner(client, user) {
  return (client?.client_user_email || "").toLowerCase() === (user?.email || "").toLowerCase();
}

export function assertStaff(role) {
  if (role !== "admin" && role !== "credit_analyst") {
    throw httpError(403, "This area is for Tshusumetso staff.");
  }
}

export function assertAdmin(role) {
  if (role !== "admin") throw httpError(403, "Only an administrator can do this.");
}

export async function ensureAgreements(db, client) {
  const existing = await listAll(db, "Agreement", { client_id: client.id });
  const have = new Set(existing.map((a) => a.agreement_type));
  const missing = AGREEMENTS.filter((a) => !have.has(a.type));
  if (!missing.length) return existing;
  const created = await db.entities.Agreement.bulkCreate(
    missing.map((a) => ({
      client_id: client.id,
      agreement_type: a.type,
      status: "pending",
      term_months: a.term_months,
      confidentiality_years: a.confidentiality_years,
      non_circumvention_months: a.non_circumvention_months,
    })),
  );
  return [...existing, ...(created || [])];
}

export async function ensureClientForUser(db, user) {
  const email = (user?.email || "").toLowerCase();
  if (!email) throw httpError(400, "Your account has no email address.");
  const existing = await getOne(db, "Client", { client_user_email: email });
  if (existing) return existing;

  const created = await db.entities.Client.create({
    company_name: user.full_name ? `${user.full_name} — client file` : "New client file",
    client_user_email: email,
    signatory_name: user.full_name || "",
    signatory_email: email,
    stage: "onboarding",
    gates: defaultGates(),
    self_registered: true,
  });
  await ensureAgreements(db, created);
  await logActivity(db, {
    clientId: created.id,
    user,
    role: "client",
    action: "Opened a client file",
  });
  return created;
}

export function buildStats(client, onboarding, agreements, documents) {
  const gates = Array.isArray(client?.gates) && client.gates.length ? client.gates : defaultGates();
  const nda = agreements.find((a) => a.agreement_type === "mutual_nda");
  const nc = agreements.find((a) => a.agreement_type === "non_circumvention");
  const ndaSigned = nda?.status === "signed";
  const ncSigned = nc?.status === "signed";
  return {
    documentsTotal: documents.length,
    verified: documents.filter((d) => d.status === "verified").length,
    pending: documents.filter((d) => d.status === "pending").length,
    rejected: documents.filter((d) => d.status === "rejected").length,
    gatesComplete: gates.filter((g) => g.status === "complete").length,
    currentGate: gates.find((g) => g.status === "active")?.gate ?? 0,
    onboardingSubmitted: onboarding?.status === "submitted",
    ndaSigned,
    ncSigned,
    agreementsSigned: ndaSigned && ncSigned,
    readyForVerification: onboarding?.status === "submitted" && ndaSigned && ncSigned && documents.length > 0,
    allVerified: documents.length > 0 && documents.every((d) => d.status === "verified"),
  };
}

const STRING_KEYS = [
  "legal_name",
  "trading_name",
  "registration_number",
  "date_registered",
  "sector",
  "bbbee_level",
  "registered_address",
  "operating_address",
  "website",
  "employees",
  "annual_turnover",
  "company_summary",
];

const LIST_FIELDS = {
  ownership: ["shareholder", "registration", "percentage", "role"],
  contacts: ["name", "role", "email", "phone"],
  projects: ["name", "client_name", "value", "year", "status", "description"],
  stakeholders: ["name", "relationship", "interest"],
  risks: ["description", "category", "likelihood", "impact", "mitigation"],
  conflicts: ["party", "nature", "mitigation"],
};

function asText(value) {
  if (value == null) return "";
  return String(value).slice(0, 2000);
}

export function sanitizeOnboarding(payload) {
  const src = payload && typeof payload === "object" ? payload : {};
  const out = {};
  for (const key of STRING_KEYS) out[key] = asText(src[key]).slice(0, 4000);
  for (const [key, fields] of Object.entries(LIST_FIELDS)) {
    const rows = Array.isArray(src[key]) ? src[key].slice(0, 40) : [];
    out[key] = rows.map((row) => {
      const clean = {};
      for (const field of fields) clean[field] = asText(row?.[field]);
      return clean;
    });
  }
  return out;
}

export async function purgeClientDocuments(db, clientId) {
  const docs = await listAll(db, "PortalDocument", { client_id: clientId });
  if (docs.length) {
    const res = await db.entities.PortalDocument.deleteMany({ client_id: clientId });
    return { removed: res?.deleted ?? docs.length };
  }
  return { removed: 0 };
}

export async function buildPortalContext(db, user) {
  const role = roleOf(user);
  const empty = {
    role,
    user: publicUser(user),
    client: null,
    onboarding: null,
    agreements: [],
    documents: [],
    submission: null,
    activity: [],
    stats: null,
  };
  if (role !== "client") return empty;

  const client = await ensureClientForUser(db, user);
  await ensureAgreements(db, client);

  const [onboarding, agreements, documents, submissions, activity] = await Promise.all([
    getOne(db, "Onboarding", { client_id: client.id }),
    listAll(db, "Agreement", { client_id: client.id }),
    listAll(db, "PortalDocument", { client_id: client.id }, { sort: "-created_date", limit: 100 }),
    listAll(db, "CreditSubmission", { client_id: client.id }, { sort: "-created_date", limit: 20 }),
    listAll(db, "PortalActivity", { client_id: client.id }, { sort: "-created_date", limit: 20 }),
  ]);

  return {
    ...empty,
    client,
    onboarding,
    agreements,
    documents,
    submission: submissions[0] ?? null,
    activity,
    stats: buildStats(client, onboarding, agreements, documents),
  };
}