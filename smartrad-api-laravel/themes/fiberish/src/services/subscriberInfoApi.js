import api from './api';

export const getSubscriberSingle = (username) => api.get(`/subscribersingle/${username}`);
export const getUsageSingle = (username) => api.get(`/usagesingle/${username}`);
export const updateSubscriber = (id, data) => api.post(`/subscriberupdate/${id}`, data);
export const clearMac = (username) => api.get(`/subscribermacdelete/${username}`);
export const enableSubscriber = (id, subscriber_enable) =>
  api.post(`/subscriberenableupdate/${id}`, { subscriber_enable });
export const changePassword = (id, password) => api.post(`/subscriberpasswordupdate/${id}`, { password });
export const changeService = (id, srvid) => api.post(`/subscribersrvidupdate/${id}`, { srvid });
export const changeExpire = (id, expiration) => api.post(`/subscriberexpirationupdate/${id}`, { expiration });
export const changeOwner = (id, ownerId) => api.post(`/subscriberownerupdate/${id}/${ownerId}`);
export const syncSubscriber = (username) => api.post(`/subscribersync/${username}`);
export const closeSession = (username) => api.get(`/sessionclosesingle/${username}/1`);
export const resetQuota = (tranId) => api.post(`/subscriberqoutareset/${tranId}`);
export const kickSubscriber = (username, nas) => api.post(`/subscriber/kick/${username}/${nas}`);
export const getUpgradePreview = (username, srvid) =>
  api.get(`/subscriber-upgrade-preview/${username}`, { params: srvid ? { srvid } : {} });
export const submitUpgrade = (username, srvid) =>
  api.post(`/subscriber-upgrade/${username}`, { srvid: String(srvid) });
export const getQuotaPackages = () => api.get('/qoutaservice');
export const buyQuota = (qoutaId, tranId) => api.post(`/buydata/${qoutaId}/${tranId}`);
export const getAddons = (username) => api.post(`/subcriber/addon/${username}`);
export const addAddon = (data) => api.post('/addonadd', data);
export const deleteAddon = (id) => api.post(`/addondelete/${id}`);
export const updateExtras = (id, data) => api.post(`/subscriberextrasupdate/${id}`, data);
export const getDataUsageSingle = (username) => api.get(`/datausage-single/${username}`);
export const getRechargePreview = (username) => api.get(`/recharge-preview/${username}`);
export const cardRecharge = (username, tranId) => api.post(`/cardrecharge/${username}/${tranId}`);
export const cardRechargeAddDays = (username, tranId, days) =>
  api.post(`/cardrechargeadddays/${username}/${tranId}/${days}`);
export const getLedger = (username) => api.post(`/subcriber/ledger/${username}`);
export const getInvoiceList = (username) => api.post(`/subcriber/invoiceList/${username}`);
export const cardRefund = (username, tranId) => api.post(`/cardrefund/${username}/${tranId}`);
export const uploadCnicFront = (username, file) => {
  const fd = new FormData();
  fd.append('cnicfront', file);
  return api.post(`/subscribercnicfront/${username}`, fd, {
    headers: { 'Content-Type': 'multipart/form-data' },
  });
};
export const uploadCnicBack = (username, file) => {
  const fd = new FormData();
  fd.append('cnicback', file);
  return api.post(`/subscribercnicback/${username}`, fd, {
    headers: { 'Content-Type': 'multipart/form-data' },
  });
};
export const updateLocation = (id, data) => api.post(`/subscriberlocationupdate/${id}`, data);
export const getSessions = (username, params) => api.get(`/sessionsingle/${username}`, { params });
export const getAuthLogs = (username) =>
  api.get(`/bad_logs_single/${username}`, { params: { _t: Date.now() } });
export const getActivityLogs = (username) => api.post(`/subcriber/logs/${username}`);
