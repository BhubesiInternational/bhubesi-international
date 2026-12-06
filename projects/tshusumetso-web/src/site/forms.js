import { submitEnquiry, submitOnboarding } from "@/lib/site-fns";

// Bridges the original form scripts to the server functions. The scripts expect what the old PHP endpoints sent:
// { ok, j: { message, ref } }, with a readable message when the server refused the form.

// FormData to a plain object: `name[]` fields become arrays, single values stay strings.
export function formToObject(formData) {
  const out = {};
  for (const [key, value] of formData.entries()) {
    if (typeof value !== "string") continue;
    if (key.endsWith("[]")) (out[key.slice(0, -2)] ??= []).push(value);
    else out[key] = value;
  }
  return out;
}

// A validation error from the server arrives as an Error whose message is the JSON list of zod issues.
function readableError(error) {
  try {
    const issues = JSON.parse(error?.message);
    if (Array.isArray(issues) && issues[0]?.message) return issues[0].message;
  } catch {
    // not a validation error
  }
  return null;
}

async function send(call, data) {
  try {
    const res = await call({ data });
    return { ok: true, j: { message: res.message, ref: res.reference } };
  } catch (error) {
    const message = readableError(error);
    if (message) return { ok: false, j: { message } };
    throw error; // the scripts show their network-error line
  }
}

export function sendEnquiry(formData) {
  const data = formToObject(formData);
  data.source_page = typeof window === "undefined" ? "" : window.location.pathname;
  return send(submitEnquiry, data);
}

export function sendOnboarding(formData) {
  const { docs_entity = [], docs_individual = [], terms_ack, consent, ...data } = formToObject(formData);
  return send(submitOnboarding, {
    ...data,
    // Only the checklist for the chosen entity type is enabled, so only one of these is ever filled.
    docs_ready: [...docs_entity, ...docs_individual],
    terms_ack: terms_ack === "yes",
    consent: consent === "yes",
  });
}
