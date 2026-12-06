import { createServerFn } from "@tanstack/react-start";
import { z } from "zod";
import { requireUser } from "@/lib/auth-middleware";
import {
  advanceGates,
  assertStaff,
  buildPortalContext,
  ensureAgreements,
  getOne,
  httpError,
  isClientOwner,
  listAll,
  logActivity,
  roleOf,
  sanitizeOnboarding,
} from "@/lib/portal.server";

const clientIdInput = z.object({ clientId: z.string().min(1) });

async function loadOwnedClient(db, user, clientId) {
  const client = await db.entities.Client.get(clientId).catch(() => null);
  if (!client) throw httpError(404, "Client file not found.");
  const role = roleOf(user);
  if (role === "client" && !isClientOwner(client, user)) {
    throw httpError(403, "This file belongs to another client.");
  }
  return { client, role };
}

export const getPortalContext = createServerFn({ method: "GET" })
  .middleware([requireUser])
  .handler(async ({ context }) => buildPortalContext(context.getBase44().asServiceRole, context.user));

export const saveOnboarding = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      clientId: z.string().min(1),
      payload: z.any(),
      submit: z.boolean().optional(),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const { client, role } = await loadOwnedClient(db, context.user, data.clientId);
    if (role === "client" && client.stage !== "onboarding") {
      throw httpError(409, "This file is locked while Tshusumetso reviews it.");
    }

    const payload = sanitizeOnboarding(data.payload);
    const existing = await getOne(db, "Onboarding", { client_id: client.id });
    const now = new Date().toISOString();

    const record = existing
      ? await db.entities.Onboarding.update(existing.id, {
          ...payload,
          ...(data.submit ? { status: "submitted", submitted_date: now } : {}),
        })
      : await db.entities.Onboarding.create({
          client_id: client.id,
          ...payload,
          status: data.submit ? "submitted" : "draft",
          submitted_date: data.submit ? now : "",
        });

    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action: data.submit ? "Submitted the onboarding pack" : "Saved onboarding progress",
    });
    return record;
  });

export const signAgreement = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      clientId: z.string().min(1),
      agreementType: z.enum(["mutual_nda", "non_circumvention"]),
      signatoryName: z.string().min(2).max(200),
      signatoryCapacity: z.string().min(2).max(200),
      signature: z.string().min(2).max(200),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const { client, role } = await loadOwnedClient(db, context.user, data.clientId);
    if (role !== "client") throw httpError(403, "Agreements are signed by the client.");
    if (client.stage !== "onboarding") {
      throw httpError(409, "This file is locked while Tshusumetso reviews it.");
    }

    const normalise = (v) => v.trim().toLowerCase().replace(/\s+/g, " ");
    if (normalise(data.signature) !== normalise(data.signatoryName)) {
      throw httpError(400, "Type your full name exactly as it appears in the signatory field.");
    }

    await ensureAgreements(db, client);
    const existing = await getOne(db, "Agreement", {
      client_id: client.id,
      agreement_type: data.agreementType,
    });
    if (!existing) throw httpError(404, "Agreement not found.");

    const signedDate = new Date().toISOString();
    const months = existing.term_months || 36;
    const effectiveUntil = new Date(
      Date.UTC(
        new Date(signedDate).getUTCFullYear(),
        new Date(signedDate).getUTCMonth() + months,
        new Date(signedDate).getUTCDate(),
      ),
    ).toISOString();

    const updated = await db.entities.Agreement.update(existing.id, {
      status: "signed",
      signatory_name: data.signatoryName,
      signatory_capacity: data.signatoryCapacity,
      signatory_email: context.user.email || "",
      signature: data.signature,
      signed_date: signedDate,
      effective_until: effectiveUntil,
    });

    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action:
        data.agreementType === "mutual_nda"
          ? "Signed the mutual NDA"
          : "Signed the non-circumvention agreement",
    });
    return updated;
  });

export const registerDocument = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      clientId: z.string().min(1),
      title: z.string().min(1).max(200),
      category: z.enum([
        "Company registration",
        "Tax",
        "B-BBEE",
        "Financials",
        "Ownership",
        "Project evidence",
        "Insurance",
        "Other",
      ]),
      fileUri: z.string().min(1).max(1000),
      fileName: z.string().max(300).optional(),
      fileSize: z.number().nonnegative().optional(),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const { client, role } = await loadOwnedClient(db, context.user, data.clientId);
    if (role === "client" && client.stage !== "onboarding" && client.stage !== "verification") {
      throw httpError(409, "Uploads are closed for this file.");
    }

    const doc = await db.entities.PortalDocument.create({
      client_id: client.id,
      title: data.title.slice(0, 200),
      category: data.category,
      file_uri: data.fileUri,
      file_name: (data.fileName || data.title).slice(0, 300),
      file_size: data.fileSize ?? 0,
      uploaded_by_email: context.user.email || "",
      status: "pending",
    });

    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action: "Uploaded a document",
      detail: `${data.title} · ${data.category}`,
    });
    return doc;
  });

export const removeDocument = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(z.object({ documentId: z.string().min(1) }))
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const doc = await db.entities.PortalDocument.get(data.documentId).catch(() => null);
    if (!doc) throw httpError(404, "Document not found.");
    const { client, role } = await loadOwnedClient(db, context.user, doc.client_id);
    if (role === "client" && client.stage !== "onboarding" && client.stage !== "verification") {
      throw httpError(409, "Uploads are closed for this file.");
    }
    await db.entities.PortalDocument.delete(doc.id);
    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action: "Removed a document",
      detail: doc.title,
    });
    return { success: true };
  });

export const updateGate = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      clientId: z.string().min(1),
      gate: z.number().min(0).max(7),
      status: z.enum(["pending", "active", "complete"]),
      notes: z.string().max(2000).optional(),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const { client, role } = await loadOwnedClient(db, context.user, data.clientId);

    const gates = (Array.isArray(client.gates) && client.gates.length
      ? client.gates
      : Array.from({ length: 8 }, (_, i) => ({ gate: i, status: "pending", notes: "" }))
    ).map((g) =>
      g.gate === data.gate
        ? {
            gate: g.gate,
            status: data.status,
            notes: data.notes ?? g.notes ?? "",
            updated_date: new Date().toISOString(),
          }
        : g,
    );

    const updated = await db.entities.Client.update(client.id, { gates });
    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action: `Updated Gate ${data.gate}`,
      detail: data.status,
    });
    return updated;
  });

export const submitForVerification = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(clientIdInput)
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const { client, role } = await loadOwnedClient(db, context.user, data.clientId);
    if (client.stage !== "onboarding") {
      throw httpError(409, "This pack has already been submitted.");
    }

    const [onboarding, agreements, documents] = await Promise.all([
      getOne(db, "Onboarding", { client_id: client.id }),
      listAll(db, "Agreement", { client_id: client.id }),
      listAll(db, "PortalDocument", { client_id: client.id }),
    ]);

    const missing = [];
    if (onboarding?.status !== "submitted") missing.push("submit the onboarding form");
    if (agreements.find((a) => a.agreement_type === "mutual_nda")?.status !== "signed") {
      missing.push("sign the mutual NDA");
    }
    if (agreements.find((a) => a.agreement_type === "non_circumvention")?.status !== "signed") {
      missing.push("sign the non-circumvention agreement");
    }
    if (!documents.length) missing.push("upload at least one due diligence document");
    if (missing.length) throw httpError(409, `Before submitting you must ${missing.join(", ")}.`);

    const updated = await db.entities.Client.update(client.id, {
      stage: "verification",
      submitted_for_verification_date: new Date().toISOString(),
      gates: advanceGates(client.gates, 5),
    });
    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action: "Submitted the pack for verification",
    });
    return updated;
  });

export const getDocumentUrl = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(z.object({ documentId: z.string().min(1) }))
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const doc = await db.entities.PortalDocument.get(data.documentId).catch(() => null);
    if (!doc) throw httpError(404, "Document not found.");
    const { role } = await loadOwnedClient(db, context.user, doc.client_id);
    if (role === "client") {
      throw httpError(403, "Verification files are only opened by Tshusumetso staff.");
    }
    if (!doc.file_uri) throw httpError(404, "This file has been purged.");
    const { signed_url } = await db.integrations.Core.CreateFileSignedUrl({
      file_uri: doc.file_uri,
      expires_in: 300,
    });
    return { signed_url, file_name: doc.file_name || doc.title };
  });

export const getStaffGateView = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(clientIdInput)
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = roleOf(context.user);
    assertStaff(role);
    const client = await db.entities.Client.get(data.clientId).catch(() => null);
    if (!client) throw httpError(404, "Client file not found.");
    return client;
  });