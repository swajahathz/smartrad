import axios from 'axios';
import { toPath } from '../config/paths';
import { API_BASE_URL } from '../config/api';
import { clearAuthStorage, isSessionExpired, touchSession } from '../utils/authSession';

const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

api.interceptors.request.use((config) => {
  config.headers['X-Portal'] = 'fiberish';
  const url = String(config.url || '');
  const isAuthCall = url.includes('/login') || url.includes('/logout');
  if (!isAuthCall && isSessionExpired()) {
    clearAuthStorage();
    if (!window.location.pathname.includes('/login')) {
      window.location.href = toPath('/login');
    }
    return Promise.reject(new axios.Cancel('Session expired'));
  }
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
    if (!isAuthCall) touchSession();
  }
  const hrmUserId = localStorage.getItem('hrm_user_id');
  if (hrmUserId) {
    config.headers['X-HRM-USER-ID'] = hrmUserId;
  }
  return config;
});

api.interceptors.response.use(
  (response) => response,
  (error) => {
    const url = String(error.config?.url || '');
    const skipLogout =
      url.includes('/login') || url.includes('/manager/impersonate');
    if (error.response?.status === 401 && !skipLogout) {
      clearAuthStorage();
      if (!window.location.pathname.includes('/login')) {
        window.location.href = toPath('/login');
      }
    }
    return Promise.reject(error);
  }
);

export const login = (name, password) => api.post('/login', { name, password });

export const logout = () => api.post('/logout');

export const getDashboardInfo = (rolesId) => api.get(`/dashboardinfo/${rolesId}`);

export const getTopupMonthlyChart = (rolesId) => api.get(`/dashboard/topup-monthly/${rolesId}`);

export const getManagerTotalCardRecharge = () => api.post('/managertotalcardrecharge');

export const getLast5Invoices = (userId) => api.post(`/manager/last5invoice/${userId}`);

export const getBadLogsReject = (params = {}) =>
  api.get('/bad_logs_reject', { params: { ...params, _t: Date.now() } });

export const updateSubscriberPasswordByName = (username, password) =>
  api.post(`/subscriberpasswordupdatebyname/${encodeURIComponent(username)}`, { password });

export const getOnlineCountMainTotal = (userId, rolesId) =>
  api.get(`/subscriber_online_count_main_total/${userId}/${rolesId}`);

const dtParamsSerializer = {
  serialize: (p) => {
    const sp = new URLSearchParams();
    Object.entries(p || {}).forEach(([key, value]) => {
      if (value != null && typeof value === 'object' && !Array.isArray(value)) {
        Object.entries(value).forEach(([subKey, subVal]) => {
          if (subVal != null && subVal !== '') {
            sp.append(`${key}[${subKey}]`, String(subVal));
          }
        });
        return;
      }
      if (value != null && value !== '') {
        sp.append(key, String(value));
      }
    });
    return sp.toString();
  },
};

/** status: online | online_active | online_expire | online_disable | offline ; allFlag: 0 = hierarchy by role, 1 = direct owner */
export const getSubscriberOnlineAjax = (ownerId, allFlag, status = 'online', params = {}) => {
  const map = {
    online: 'subscriber_online_ajax',
    online_active: 'subscriber_online_active_ajax',
    online_expire: 'subscriber_online_expire_ajax',
    online_disable: 'subscriber_online_disable_ajax',
    offline: 'subscriber_offline_ajax',
  };
  const path = map[status] || map.online;
  return api.get(`/${path}/${ownerId}/${allFlag}`, {
    params,
    paramsSerializer: dtParamsSerializer,
  });
};

export const getWalletBalance = (rolesId) => api.get(`/dashboard/wallet/${rolesId}`);

/** Topup invoices report: type 1=All, 2=Send, 3=Received ; manager 0=All receivers */
export const getTopupInvoice = (userId, startDate, endDate, type, managerId) =>
  api.get(`/topupinvoice/${userId}/${startDate}/${endDate}/${type}/${managerId}`);

/** Recharge invoices report for a manager owner id */
export const getRechargeInvoice = (managerId, startDate, endDate) =>
  api.get(`/rechargeinvoice/${managerId}/${startDate}/${endDate}`);

/** Commission topup invoices for a manager (receiver) id */
export const getCommissionTopupInvoice = (userId, startDate, endDate) =>
  api.get(`/commissiontopupinvoice/${userId}/${startDate}/${endDate}`);

/** Commission dashboard stats (this/last/all/pending/isolated) */
export const getCommissionDashboard = () => api.post('/commissiondashboard');

/** Commission report: status 0=All, 1=Received, 2=Pending, 3=Isolate */
export const getCommissionReport = (startDate, endDate, status = '0') =>
  api.post(`/commissionreport/${startDate}/${endDate}/${status}/1/1`);

/** Collect all pending (released) commission into wallet */
export const collectCommission = (receiverId, tranId) =>
  api.post(`/commissioncollect/${receiverId}/${tranId}`);

export const getManagerHierarchy = (lite = true) =>
  api.get('/manager/hierarchy', { params: lite ? { lite: 1 } : undefined });

export const getManagerHierarchyCounts = () => api.get('/manager/hierarchy/counts');

/** List managers under viewer: typeId = target roles_id (3 Franchise, 4 Dealer, …) */
export const getManagersByType = (typeId, userId, rolesId) =>
  api.get(`/users/${typeId}/${userId}/${rolesId}`);

export const getManagerOnlineCounts = (managers) =>
  api.post('/users/online-counts', { managers });

export const getManagerSingle = (managername) =>
  api.get(`/managersingle/${encodeURIComponent(managername)}`);

export const impersonateManager = (managername) =>
  api.post(`/manager/impersonate/${encodeURIComponent(managername)}`);

export const getManagerSingleById = (id) =>
  api.get(`/managersinglebyid/${id}`);

export const getManagerHierarchyById = (id) =>
  api.get(`/manager/hierarchybyid/${id}`);

export const deleteManager = (userId) =>
  api.post(`/managerdelete/${userId}`);

export const registerManager = (payload) =>
  api.post('/register', payload);

export const getManagerPermission = (managername) =>
  api.get(`/manager/permission/${encodeURIComponent(managername)}`);

export const getAssignedServices = (userId, rolesId) =>
  api.get(`/assignservice/${userId}/${rolesId}`);

export const getSubscribersAjax = (manager, status, subscriber, service, params = {}) =>
  api.get(`/subscriber_ajax/${manager}/${status}/${subscriber}/${service}`, {
    params,
    paramsSerializer: {
      serialize: (p) => {
        const sp = new URLSearchParams();
        Object.entries(p || {}).forEach(([key, value]) => {
          if (value != null && typeof value === 'object' && !Array.isArray(value)) {
            Object.entries(value).forEach(([subKey, subVal]) => {
              if (subVal != null && subVal !== '') {
                sp.append(`${key}[${subKey}]`, String(subVal));
              }
            });
            return;
          }
          if (value != null && value !== '') {
            sp.append(key, String(value));
          }
        });
        return sp.toString();
      },
    },
  });

export const getSubscriberOnlineStatusBatch = (payload) =>
  api.post('/subscriber_online_status_batch', payload);

export const getSubscriberSingle = (username) => api.get(`/subscribersingle/${username}`);

export const getUsageSingle = (username) => api.get(`/usagesingle/${username}`);

export const createSubscriber = (payload) => api.post('/subscriberadd', payload);

export const getUpcomingExpire = (payload) =>
  api.post('/subscriberupcomingexpire', payload);

export const bulkChargeSubscribers = (usernames) =>
  api.post('/bulk-charge-subscriber-add', { usernames });

export const bulkEnableSubscribers = (usernames) =>
  api.post('/subscriberbulkenablenew', { usernames });

export const bulkDisableSubscribers = (usernames) =>
  api.post('/subscriberbulkdisablenew', { usernames });

export default api;
