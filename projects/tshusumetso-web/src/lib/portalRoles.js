export const PORTAL_ROLES = {
  CLIENT: "client",
  ANALYST: "credit_analyst",
  ADMIN: "admin",
};

export const ROLE_LABEL = {
  client: "Client",
  credit_analyst: "Credit Analyst",
  admin: "Administrator",
};

export const ROLE_DESCRIPTION = {
  client: "Your own onboarding file, gate progress and uploads.",
  credit_analyst: "Verification queue and every client file under review.",
  admin: "Full oversight of clients, submissions and portal access.",
};

/**
 * A user's portal layer. Base44's built-in `role` stays "admin" / "user";
 * the analyst layer is carried on the locked `portal_role` user field.
 */
export function resolvePortalRole(user) {
  if (!user) return null;
  if (user.role === "admin") return PORTAL_ROLES.ADMIN;
  if (user.portal_role === PORTAL_ROLES.ANALYST) return PORTAL_ROLES.ANALYST;
  return PORTAL_ROLES.CLIENT;
}

export function isStaff(role) {
  return role === PORTAL_ROLES.ADMIN || role === PORTAL_ROLES.ANALYST;
}

export function isAdmin(role) {
  return role === PORTAL_ROLES.ADMIN;
}