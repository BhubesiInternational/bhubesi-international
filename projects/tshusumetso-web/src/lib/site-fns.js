import { createServerFn } from "@tanstack/react-start";
import { z } from "zod";
import { requireUser } from "@/lib/auth-middleware";
import { assertStaff, listAll, roleOf } from "@/lib/portal.server";

// Server functions behind the public website's forms, and the staff inbox in the portal that receives them.
//
// The two submit functions are reachable by anonymous visitors, so they run as the visitor (never asServiceRole):
// WebEnquiry and OnboardingRequest allow anyone to create and only admins to read (base44/entities/*.jsonc). Every
// field is bounded and typed here; a filled honeypot gets a normal-looking answer and stores nothing.

const text = (max) => z.string().trim().max(max);
const optional = (max) => text(max).optional().default("");
const list = (max, items = 30) => z.array(text(max)).max(items).optional().default([]);

// A short reference the client can quote: TSH-<yymmdd>-<5 random characters>.
function newReference() {
  const alphabet = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
  const bytes = crypto.getRandomValues(new Uint8Array(5));
  const code = Array.from(bytes, (b) => alphabet[b % alphabet.length]).join("");
  const day = new Date().toISOString().slice(2, 10).replace(/-/g, "");
  return `TSH-${day}-${code}`;
}

const enquiryInput = z.object({
  name: text(120).min(1, "Please tell us your name."),
  email: z.string().trim().email("Please enter a valid email address.").max(160),
  organisation: optional(160),
  message: text(5000).min(1, "Please tell us a little about the project."),
  source_page: optional(120),
  website: optional(200), // honeypot
});

export const submitEnquiry = createServerFn({ method: "POST" })
  .validator((data) => enquiryInput.parse(data))
  .handler(async ({ data, context }) => {
    const { website, ...fields } = data;
    if (website) return { ok: true, message: "Thank you. We will be in touch shortly." };
    const reference = newReference();
    await context.getBase44().entities.WebEnquiry.create({ ...fields, reference, status: "new" });
    return { ok: true, reference, message: "Thank you. We will be in touch shortly." };
  });

const onboardingInput = z
  .object({
    entity_type: z.enum(["Company", "Trust", "Other entity", "Individual"]),
    legal_name: text(160).min(1),
    trading_name: optional(160),
    reg_number: optional(60),
    vat_number: optional(40),
    physical_address: text(400).min(1),
    postal_address: optional(400),
    contact_person: text(120).min(1),
    position: optional(120),
    email: z.string().trim().email().max(160),
    mobile: text(40).min(5),
    website_url: optional(200),
    industry: optional(200),
    referred_by: optional(160),
    services: list(80, 10).refine((v) => v.length > 0, "Choose at least one service."),
    project_name: text(160).min(1),
    sector: text(200).min(1),
    sector_other: optional(160),
    project_stage: z.enum(["Idea", "Feasibility", "Pre-financial close", "Operating"]),
    funding_amount: optional(40),
    funding_currency: z.enum(["ZAR", "USD", "EUR", "GBP", "Other"]).optional().default("ZAR"),
    countries: list(60, 10).refine((v) => v.length > 0, "Choose at least one country."),
    country_other: optional(160),
    funders: optional(300),
    timeline: optional(160),
    summary: optional(3000),
    docs_ready: list(160, 20),
    terms_ack: z.literal(true, { error: "Please confirm you have read the engagement terms." }),
    consent: z.literal(true, { error: "Your consent is needed to process the form." }),
    signature_name: text(120).min(1),
    website: optional(200), // honeypot
  })
  .refine((v) => v.entity_type === "Individual" || v.reg_number, {
    message: "A registration number is required for a company, trust or other entity.",
    path: ["reg_number"],
  });

export const submitOnboarding = createServerFn({ method: "POST" })
  .validator((data) => onboardingInput.parse(data))
  .handler(async ({ data, context }) => {
    const { website, ...fields } = data;
    const reference = newReference();
    if (website) return { ok: true, reference };
    // The server's date is the signature date, as on the original site.
    const signed_date = new Date().toISOString().slice(0, 10);
    await context.getBase44().entities.OnboardingRequest.create({ ...fields, reference, signed_date, status: "new" });
    return { ok: true, reference };
  });

// ---------------------------------------------------------------------------------------------------------------
// Staff inbox: the website's enquiries and onboarding requests, inside the portal. Staff only.

export const getWebInbox = createServerFn({ method: "GET" })
  .middleware([requireUser])
  .handler(async ({ context }) => {
    assertStaff(roleOf(context.user));
    const db = context.getBase44().asServiceRole;
    const [enquiries, onboarding] = await Promise.all([
      listAll(db, "WebEnquiry", {}, { sort: "-created_date", limit: 200 }),
      listAll(db, "OnboardingRequest", {}, { sort: "-created_date", limit: 200 }),
    ]);
    return { enquiries, onboarding };
  });

const STATUSES = {
  WebEnquiry: ["new", "in_progress", "closed"],
  OnboardingRequest: ["new", "reviewing", "invited", "declined"],
};

export const updateWebInboxItem = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator((data) =>
    z
      .object({
        kind: z.enum(["WebEnquiry", "OnboardingRequest"]),
        id: z.string().min(1).max(64),
        status: z.string().max(20),
        staff_notes: z.string().max(4000).optional(),
      })
      .refine((v) => STATUSES[v.kind].includes(v.status), { message: "Unknown status." })
      .parse(data),
  )
  .handler(async ({ data, context }) => {
    assertStaff(roleOf(context.user));
    const db = context.getBase44().asServiceRole;
    const handler = data.kind === "WebEnquiry" ? "handled_by_email" : "reviewed_by_email";
    const patch = { status: data.status, [handler]: context.user.email };
    if (data.staff_notes !== undefined) patch.staff_notes = data.staff_notes;
    await db.entities[data.kind].update(data.id, patch);
    return { ok: true };
  });
