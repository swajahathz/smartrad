/**
 * Permission helpers aligned with interface subscriber_info blades.
 *
 * Manager perms (rc_managers_permission): perm_ExpireEdit, …
 * HRM perms (hrm_roles): when login is HRM; null hrmPerm = full access for HRM checks.
 */

export function normalizeManagerPermission(permissions) {
  if (!permissions) return null;
  if (Array.isArray(permissions)) return permissions[0] || null;
  return permissions;
}

export function normalizeHrmPermission(hrmPerm) {
  if (!hrmPerm) return null;
  if (Array.isArray(hrmPerm)) return hrmPerm[0] || null;
  return hrmPerm;
}

function hrmAllows(hrmPerm, key) {
  // Interface: is_null($hrm_perm) || $hrm_perm[key] == 1
  if (hrmPerm == null) return true;
  return Number(hrmPerm[key]) === 1;
}

function managerAllows(managerPerm, key) {
  if (!managerPerm) return false;
  return Number(managerPerm[key]) === 1;
}

/**
 * Flags for subscriber quick-actions (interface-aligned).
 * Admin (roles_id 2): Sync / Owner / Reset Quota with HRM gate.
 * Upgrade: Admin, Franchise (3), Dealer (4), Subdealer (5) with HRM gate.
 * Change Expire: any role with manager perm_ExpireEdit (+ HRM gate).
 */
export function getSubscriberActionFlags({ rolesId, permissions, hrmPerm }) {
  const isAdmin = Number(rolesId) === 2;
  const canUseUpgrade = [2, 3, 4, 5].includes(Number(rolesId));
  const mgr = normalizeManagerPermission(permissions);
  const hrm = normalizeHrmPermission(hrmPerm);

  return {
    canUpgrade: canUseUpgrade && hrmAllows(hrm, 'perm_subs_package_upgrade'),
    canChangeExpire: managerAllows(mgr, 'perm_ExpireEdit') && hrmAllows(hrm, 'perm_chn_expire'),
    canChangeOwner: isAdmin && hrmAllows(hrm, 'perm_chn_own'),
    canSync: isAdmin,
    canResetQuota: isAdmin && hrmAllows(hrm, 'perm_reset_qouta'),
  };
}
