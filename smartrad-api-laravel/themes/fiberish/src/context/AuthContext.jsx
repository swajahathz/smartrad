import { createContext, useCallback, useContext, useEffect, useState } from 'react';
import {
  impersonateManager,
  login as apiLogin,
  logout as apiLogout,
} from '../services/api';
import { toPath } from '../config/paths';
import {
  clearAuthStorage,
  getLoginAt,
  isSessionExpired,
  startSessionClock,
  touchSession,
} from '../utils/authSession';

const AuthContext = createContext(null);

function readJson(key) {
  try {
    const stored = localStorage.getItem(key);
    return stored ? JSON.parse(stored) : null;
  } catch {
    return null;
  }
}

function sessionRoleId() {
  const user = readJson('user');
  const details = readJson('details');
  return Number(details?.[0]?.roles_id ?? user?.roles_id ?? 0);
}

if (typeof window !== 'undefined') {
  // Stored login older than 24h or idle for 4h: drop it before the app renders.
  if (isSessionExpired()) clearAuthStorage();
}

function applyLoginPayload(data) {
  localStorage.setItem('token', data.token);
  startSessionClock(Number(data.login_at) || Date.now());
  localStorage.setItem('user', JSON.stringify(data.user));
  localStorage.setItem('details', JSON.stringify(data.details));
  localStorage.setItem('permissions', JSON.stringify(data.permissions));
  localStorage.setItem('login_type', data.login_type || 'normal');
  if (data.hrm_perm && !Array.isArray(data.hrm_perm)) {
    localStorage.setItem('hrm_perm', JSON.stringify(data.hrm_perm));
  } else {
    localStorage.removeItem('hrm_perm');
  }
  if (data.hrm_user_id) {
    localStorage.setItem('hrm_user_id', String(data.hrm_user_id));
  } else {
    localStorage.removeItem('hrm_user_id');
  }
  if (data.can_create_junior != null && data.can_create_junior !== '') {
    localStorage.setItem('can_create_junior', Number(data.can_create_junior) === 1 ? '1' : '0');
  }
}

function captureAuthSnapshot() {
  const token = localStorage.getItem('token');
  if (!token) return null;
  return {
    token,
    user: localStorage.getItem('user'),
    details: localStorage.getItem('details'),
    permissions: localStorage.getItem('permissions'),
    login_type: localStorage.getItem('login_type') || 'normal',
    hrm_perm: localStorage.getItem('hrm_perm'),
    hrm_user_id: localStorage.getItem('hrm_user_id'),
    can_create_junior: localStorage.getItem('can_create_junior'),
    login_at: getLoginAt(),
  };
}

function restoreAuthSnapshot(snapshot) {
  if (!snapshot?.token) return false;
  localStorage.setItem('token', snapshot.token);
  if (snapshot.user) localStorage.setItem('user', snapshot.user);
  if (snapshot.details) localStorage.setItem('details', snapshot.details);
  if (snapshot.permissions) localStorage.setItem('permissions', snapshot.permissions);
  localStorage.setItem('login_type', snapshot.login_type || 'normal');
  if (snapshot.hrm_perm) {
    localStorage.setItem('hrm_perm', snapshot.hrm_perm);
  } else {
    localStorage.removeItem('hrm_perm');
  }
  if (snapshot.hrm_user_id) {
    localStorage.setItem('hrm_user_id', snapshot.hrm_user_id);
  } else {
    localStorage.removeItem('hrm_user_id');
  }
  if (snapshot.can_create_junior != null && snapshot.can_create_junior !== '') {
    localStorage.setItem('can_create_junior', snapshot.can_create_junior);
  } else {
    localStorage.removeItem('can_create_junior');
  }
  return true;
}

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => readJson('user'));
  const [details, setDetails] = useState(() => readJson('details'));
  const [permissions, setPermissions] = useState(() => readJson('permissions'));
  const [hrmPerm, setHrmPerm] = useState(() => readJson('hrm_perm'));
  const [jumpUsername, setJumpUsername] = useState(() => localStorage.getItem('jump_username') || '');
  const [canCreateJunior, setCanCreateJunior] = useState(() => localStorage.getItem('can_create_junior') === '1');
  const [loading, setLoading] = useState(false);

  const rememberCanCreateJunior = useCallback((value) => {
    if (value == null || value === '') return;
    const on = Number(value) === 1;
    localStorage.setItem('can_create_junior', on ? '1' : '0');
    setCanCreateJunior(on);
  }, []);

  const isAuthenticated = !!localStorage.getItem('token') && !isSessionExpired();

  // Track activity and auto-logout when the session runs past its limits.
  useEffect(() => {
    const onActivity = () => touchSession();
    const events = ['click', 'keydown', 'scroll', 'touchstart'];
    events.forEach((e) => window.addEventListener(e, onActivity, { passive: true }));

    const check = () => {
      if (!isSessionExpired()) return;
      apiLogout().catch(() => {});
      clearAuthStorage();
      setUser(null);
      setDetails(null);
      setPermissions(null);
      setHrmPerm(null);
      setJumpUsername('');
      setCanCreateJunior(false);
      if (!window.location.pathname.includes('/login')) {
        window.location.href = toPath('/login');
      }
    };
    const timer = window.setInterval(check, 60 * 1000);
    document.addEventListener('visibilitychange', check);

    return () => {
      events.forEach((e) => window.removeEventListener(e, onActivity));
      window.clearInterval(timer);
      document.removeEventListener('visibilitychange', check);
    };
  }, []);

  const syncAuthState = (data) => {
    applyLoginPayload(data);
    setUser(data.user);
    setDetails(data.details);
    setPermissions(data.permissions);
    setHrmPerm(data.hrm_perm || null);
    if (data.can_create_junior != null && data.can_create_junior !== '') {
      setCanCreateJunior(Number(data.can_create_junior) === 1);
    }
  };

  const login = async (name, password) => {
    setLoading(true);
    try {
      const { data } = await apiLogin(name, password);
      if (data.status === 1) {
        syncAuthState(data);
        localStorage.removeItem('jump_username');
        localStorage.removeItem('jump_from');
        localStorage.removeItem('jump_return');
        setJumpUsername('');
        return { success: true };
      }
      return { success: false, message: data.message || 'Login failed' };
    } catch (err) {
      return {
        success: false,
        message: err.response?.data?.message || 'Invalid username or password',
      };
    } finally {
      setLoading(false);
    }
  };

  const logout = async () => {
    try {
      await apiLogout();
    } catch {
      // ignore logout errors
    }
    localStorage.clear();
    setUser(null);
    setDetails(null);
    setPermissions(null);
    setHrmPerm(null);
    setJumpUsername('');
    setCanCreateJunior(false);
  };

  /** Jump into a downline manager session without using their password. */
  const jumpToManager = async (targetUsername) => {
    const loginBy = user?.name || details?.[0]?.managername;
    const snapshot = captureAuthSnapshot();
    if (!loginBy || !targetUsername || !snapshot) {
      return { success: false, message: 'Missing login context' };
    }

    try {
      const { data } = await impersonateManager(targetUsername);
      if (Number(data.status) !== 1 || !data.token) {
        return { success: false, message: data.message || 'Jump failed' };
      }

      const jumperRole = user?.roles_id ?? details?.[0]?.roles_id ?? '';
      localStorage.setItem('jump_return', JSON.stringify(snapshot));
      syncAuthState(data);
      localStorage.setItem('jump_username', loginBy);
      localStorage.setItem('jump_from', String(jumperRole));
      setJumpUsername(loginBy);
      return { success: true };
    } catch (err) {
      const apiMessage = err.response?.data?.message;
      return {
        success: false,
        message: apiMessage || 'Jump failed',
      };
    }
  };

  /** Return to the manager that jumped in. */
  const jumpBack = async () => {
    let snapshot = null;
    try {
      snapshot = JSON.parse(localStorage.getItem('jump_return') || 'null');
    } catch {
      snapshot = null;
    }
    if (!restoreAuthSnapshot(snapshot)) {
      return { success: false, message: 'No jump session' };
    }

    try {
      syncAuthState({
        token: snapshot.token,
        user: snapshot.user ? JSON.parse(snapshot.user) : null,
        details: snapshot.details ? JSON.parse(snapshot.details) : null,
        permissions: snapshot.permissions ? JSON.parse(snapshot.permissions) : null,
        login_type: snapshot.login_type || 'normal',
        hrm_perm: snapshot.hrm_perm ? JSON.parse(snapshot.hrm_perm) : null,
        hrm_user_id: snapshot.hrm_user_id || null,
        can_create_junior: snapshot.can_create_junior,
        login_at: snapshot.login_at,
      });
      localStorage.removeItem('jump_username');
      localStorage.removeItem('jump_from');
      localStorage.removeItem('jump_return');
      setJumpUsername('');
      return { success: true };
    } catch (err) {
      return {
        success: false,
        message: err.message || 'Jump back failed',
      };
    }
  };

  const rolesId = details?.[0]?.roles_id ?? user?.roles_id ?? null;

  return (
    <AuthContext.Provider
      value={{
        user,
        details,
        permissions,
        hrmPerm,
        rolesId,
        jumpUsername,
        canCreateJunior,
        rememberCanCreateJunior,
        isAuthenticated,
        loading,
        login,
        logout,
        jumpToManager,
        jumpBack,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used within AuthProvider');
  return ctx;
}
