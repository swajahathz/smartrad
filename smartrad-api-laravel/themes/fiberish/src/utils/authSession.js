/** Client-side session limits for the Fiberish portal. */
export const SESSION_MAX_AGE_MS = 24 * 60 * 60 * 1000; // absolute: 24 hours after login
export const SESSION_IDLE_MS = 4 * 60 * 60 * 1000; // idle: 4 hours without activity

const LOGIN_AT = 'login_at';
const LAST_ACTIVITY = 'last_activity';

const AUTH_KEYS = [
  'token',
  'user',
  'details',
  'permissions',
  'login_type',
  'hrm_perm',
  'hrm_user_id',
  'can_create_junior',
  'jump_username',
  'jump_from',
  'jump_return',
  LOGIN_AT,
  LAST_ACTIVITY,
];

function readTime(key) {
  try {
    const n = Number(localStorage.getItem(key));
    return Number.isFinite(n) && n > 0 ? n : 0;
  } catch {
    return 0;
  }
}

export function startSessionClock(loginAt = Date.now()) {
  try {
    localStorage.setItem(LOGIN_AT, String(loginAt));
    localStorage.setItem(LAST_ACTIVITY, String(Date.now()));
  } catch {
    // storage unavailable
  }
}

export function getLoginAt() {
  return readTime(LOGIN_AT);
}

let lastTouch = 0;
/** Record user/API activity (throttled to one write per 30s). */
export function touchSession() {
  const now = Date.now();
  if (now - lastTouch < 30 * 1000) return;
  lastTouch = now;
  try {
    if (localStorage.getItem('token')) {
      localStorage.setItem(LAST_ACTIVITY, String(now));
    }
  } catch {
    // storage unavailable
  }
}

/** True when a token exists but the session is too old or idle (or has no timestamps = pre-change login). */
export function isSessionExpired() {
  let token = null;
  try {
    token = localStorage.getItem('token');
  } catch {
    return false;
  }
  if (!token) return false;
  const loginAt = readTime(LOGIN_AT);
  const lastActivity = readTime(LAST_ACTIVITY);
  if (!loginAt || !lastActivity) return true;
  const now = Date.now();
  return now - loginAt > SESSION_MAX_AGE_MS || now - lastActivity > SESSION_IDLE_MS;
}

export function clearAuthStorage() {
  try {
    AUTH_KEYS.forEach((k) => localStorage.removeItem(k));
  } catch {
    // storage unavailable
  }
}
