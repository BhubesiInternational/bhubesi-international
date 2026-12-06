import { createServerFn } from "@tanstack/react-start";
import { z } from "zod";
import { requireUser } from "@/lib/auth-middleware";
import {
  advanceGates,
  assertAdmin,
  assertStaff,
  buildStats,
  getOne,
  httpError,
  listAll,
  logActivity,
  purgeClientDocuments,
  roleOf,
} from "@/lib/portal.server";

async function requireStaff(db, user) {
  const role = roleOf(user);
  assertStaff(role);
  return role;
}

export const getStaffOverview = createServerFn({ method: "GET" })
  .middleware([requireUser])
  .handler(async ({ context }) => {
    const db = context.getBase44().asServiceRole;
    const role = await requireStaff(db, context.user);

    const [clients, documents, submissions, activity] = await Promise.all([
      listAll(db, "Client", {}, { sort: "-created_date", limit: 100 }),
      listAll(db, "PortalDocument", {}, { sort: "-created_date", limit: 500 }),
      listAll(db, "CreditSubmission", {}, { sort: "-created_date", limit: 100 }),
      listAll(db, "PortalActivity", {}, { sort: "-created_date", limit: 25 }),
    ]);

    const byClient = new Map();
    for (const doc of documents) {
      const entry = byClient.get(doc.client_id) || { total: 0, pending: 0, verified: 0, rejected: 0 };
      entry.total += 1;
      if (entry[doc.status] != null) entry[doc.status] += 1;
      byClient.set(doc.client_id, entry);
    }

    const enriched = clients.map((c) => ({
      ...c,
      doc_counts: byClient.get(c.id) || { total: 0, pending: 0, verified: 0, rejected: 0 },
      submission: submissions.find((s) => s.client_id === c.id) || null,
    }));

    return {
      role,
      clients: enriched,
      queue: documents.filter((d) => d.status !== "verified"),
      submissions,
      activity,
      metrics: {
        clients: clients.length,
        inVerification: clients.filter((c) => c.stage === "verification").length,
        pendingDocuments: documents.filter((d) => d.status === "pending").length,
        withCommittee: clients.filter((c) => c.stage === "committee").length,
        purged: submissions.filter((s) => s.purge_status === "complete").length,
      },
    };
  });

export const getClientFile = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(z.object({ clientId: z.string().min(1) }))
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = await requireStaff(db, context.user);

    const client = await db.entities.Client.get(data.clientId).catch(() => null);
    if (!client) throw httpError(404, "Client file not found.");

    const [onboarding, agreements, documents, submissions, activity] = await Promise.all([
      getOne(db, "Onboarding", { client_id: client.id }),
      listAll(db, "Agreement", { client_id: client.id }),
      listAll(db, "PortalDocument", { client_id: client.id }, { sort: "-created_date", limit: 100 }),
      listAll(db, "CreditSubmission", { client_id: client.id }, { sort: "-created_date", limit: 20 }),
      listAll(db, "PortalActivity", { client_id: client.id }, { sort: "-created_date", limit: 30 }),
    ]);

    return {
      role,
      client,
      onboarding,
      agreements,
      documents,
      submission: submissions[0] ?? null,
      activity,
      stats: buildStats(client, onboarding, agreements, documents),
    };
  });

export const reviewDocument = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      documentId: z.string().min(1),
      status: z.enum(["pending", "verified", "rejected"]),
      notes: z.string().max(2000).optional(),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = await requireStaff(db, context.user);

    const doc = await db.entities.PortalDocument.get(data.documentId).catch(() => null);
    if (!doc) throw httpError(404, "Document not found.");

    const updated = await db.entities.PortalDocument.update(doc.id, {
      status: data.status,
      review_notes: data.notes || "",
      reviewer_email: context.user.email || "",
      reviewed_date: new Date().toISOString(),
    });

    await logActivity(db, {
      clientId: doc.client_id,
      user: context.user,
      role,
      action:
        data.status === "verified"
          ? "Verified a document"
          : data.status === "rejected"
            ? "Raised a query on a document"
            : "Returned a document to the queue",
      detail: doc.title,
    });
    return updated;
  });

export const releaseToCommittee = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(z.object({ clientId: z.string().min(1) }))
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = await requireStaff(db, context.user);

    const client = await db.entities.Client.get(data.clientId).catch(() => null);
    if (!client) throw httpError(404, "Client file not found.");
    if (client.stage !== "verification") {
      throw httpError(409, "Only a pack in verification can be released to the credit committee.");
    }

    const [onboarding, agreements, documents, existing] = await Promise.all([
      getOne(db, "Onboarding", { client_id: client.id }),
      listAll(db, "Agreement", { client_id: client.id }),
      listAll(db, "PortalDocument", { client_id: client.id }),
      listAll(db, "CreditSubmission", { client_id: client.id }),
    ]);

    if (onboarding?.status !== "submitted") throw httpError(409, "The onboarding form has not been submitted.");
    const ndaSigned = agreements.find((a) => a.agreement_type === "mutual_nda")?.status === "signed";
    const ncSigned = agreements.find((a) => a.agreement_type === "non_circumvention")?.status === "signed";
    if (!ndaSigned || !ncSigned) throw httpError(409, "Both agreements must be executed first.");
    if (!documents.length) throw httpError(409, "There are no documents in this pack.");
    const unverified = documents.filter((d) => d.status !== "verified");
    if (unverified.length) {
      throw httpError(409, `${unverified.length} document(s) are still unverified or queried.`);
    }

    const summary = documents.map((d) => ({ title: d.title, category: d.category }));
    const now = new Date();
    const reference = `TFS-CC-${now.getUTCFullYear()}-${String(existing.length + 1).padStart(4, "0")}`;

    const purge = await purgeClientDocuments(db, client.id);

    const submission = await db.entities.CreditSubmission.create({
      client_id: client.id,
      reference,
      company_name: client.company_name,
      submitted_by_email: context.user.email || "",
      submitted_date: now.toISOString(),
      status: "submitted",
      documents_count: summary.length,
      documents_summary: summary,
      gates_snapshot: (client.gates || []).map((g) => ({ gate: g.gate, status: g.status })),
      purge_status: "complete",
      purge_date: now.toISOString(),
      purge_summary: `${purge.removed} document record(s) purged at hand-off`,
    });

    await db.entities.Client.update(client.id, {
      stage: "committee",
      gates: advanceGates(client.gates, 6),
    });

    await logActivity(db, {
      clientId: client.id,
      user: context.user,
      role,
      action: "Released the pack to the credit committee",
      detail: `${reference} · ${summary.length} document(s) purged`,
    });

    return { submission, purged: purge.removed };
  });

export const recordDecision = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      submissionId: z.string().min(1),
      decision: z.enum(["in_review", "approved", "declined", "referred"]),
      notes: z.string().max(4000).optional(),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = await requireStaff(db, context.user);

    const submission = await db.entities.CreditSubmission.get(data.submissionId).catch(() => null);
    if (!submission) throw httpError(404, "Submission not found.");

    const updated = await db.entities.CreditSubmission.update(submission.id, {
      status: data.decision,
      decision_notes: data.notes || "",
      decided_by_email: context.user.email || "",
      decided_date: new Date().toISOString(),
    });

    const client = await db.entities.Client.get(submission.client_id).catch(() => null);
    if (client) {
      const stage =
        data.decision === "approved" ? "approved" : data.decision === "declined" ? "declined" : "committee";
      const gates =
        data.decision === "approved" ? advanceGates(client.gates, 7) : client.gates;
      await db.entities.Client.update(client.id, { stage, gates });
    }

    await logActivity(db, {
      clientId: submission.client_id,
      user: context.user,
      role,
      action: `Recorded a committee decision: ${data.decision.replace("_", " ")}`,
      detail: submission.reference,
    });
    return updated;
  });

export const listTeam = createServerFn({ method: "GET" })
  .middleware([requireUser])
  .handler(async ({ context }) => {
    const db = context.getBase44().asServiceRole;
    assertAdmin(roleOf(context.user));
    const users = await db.entities.User.list();
    return (users || []).map((u) => ({
      id: u.id,
      email: u.email,
      full_name: u.full_name,
      role: u.role,
      portal_role: u.portal_role || "",
    }));
  });

export const setPortalRole = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      email: z.string().email(),
      portalRole: z.enum(["", "credit_analyst"]),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = roleOf(context.user);
    assertAdmin(role);

    const users = await db.entities.User.list();
    const target = (users || []).find((u) => (u.email || "").toLowerCase() === data.email.toLowerCase());
    if (!target) throw httpError(404, "That person has not joined the portal yet.");

    const updated = await db.entities.User.update(target.id, { portal_role: data.portalRole });
    await logActivity(db, {
      clientId: "",
      user: context.user,
      role,
      action: data.portalRole === "credit_analyst" ? "Granted credit analyst access" : "Removed credit analyst access",
      detail: data.email,
    });
    return { id: updated.id, email: updated.email, portal_role: updated.portal_role || "" };
  });

export const inviteMember = createServerFn({ method: "POST" })
  .middleware([requireUser])
  .validator(
    z.object({
      email: z.string().email(),
      portalRole: z.enum(["", "credit_analyst"]),
    }),
  )
  .handler(async ({ data, context }) => {
    const db = context.getBase44().asServiceRole;
    const role = roleOf(context.user);
    assertAdmin(role);

    await db.users.inviteUser(data.email, "user");

    let assigned = false;
    if (data.portalRole) {
      const users = await db.entities.User.list();
      const target = (users || []).find((u) => (u.email || "").toLowerCase() === data.email.toLowerCase());
      if (target) {
        await db.entities.User.update(target.id, { portal_role: data.portalRole });
        assigned = true;
      }
    }

    await logActivity(db, {
      clientId: "",
      user: context.user,
      role,
      action: "Invited a team member",
      detail: data.email,
    });
    return { invited: true, roleAssigned: assigned };
  });

export const getActivityLog = createServerFn({ method: "GET" })
  .middleware([requireUser])
  .handler(async ({ context }) => {
    const db = context.getBase44().asServiceRole;
    assertAdmin(roleOf(context.user));
    const [activity, clients] = await Promise.all([
      listAll(db, "PortalActivity", {}, { sort: "-created_date", limit: 200 }),
      listAll(db, "Client", {}, { limit: 200 }),
    ]);
    return {
      activity,
      clients: clients.map((c) => ({ id: c.id, company_name: c.company_name })),
    };
  });