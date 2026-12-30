import api from './api';

/** Hierarchy-aware dashboard counts for a manager (includes downline). */
export const getManagerDashboardInfo = (managerId) =>
  api.get(`/dashboardinfo/manager/${managerId}`);

export const getManagerSubscribers = (userId) =>
  api.get(`/subscriber/${userId}`);

export const getManagerSyncStatus = (ownerId) =>
  api.get(`/subscriber-sync-status/${ownerId}`);

export const getManagerSyncUsernames = (ownerId) =>
  api.get(`/subscribersync-usernames/${ownerId}`);

export const importSubscriberSyncBatch = (ownerId, usernames) =>
  api.post(`/import-subscriber-sync-batch/${ownerId}`, { usernames });

export const kickManagerSubscribersBulk = (ownerId, type) =>
  api.post(`/subscriberkickbulk/${ownerId}`, { type });

export const updateManager = (userId, payload) =>
  api.post(`/managerupdate/${userId}`, payload);

export const updateManagerMacLock = (userId, status) =>
  api.get(`/managermacupdate/${userId}/${status}`);

export const updateManagerEnable = (userId, enablemanager) =>
  api.post(`/managerenableupdate/${userId}`, { enablemanager });

export const approveManager = (userId) =>
  api.post(`/managerapprove/${userId}`);

export const updateManagerVlan = (userId, vlan) =>
  api.post(`/managervlanupdate/${userId}`, { vlan });

export const updateManagerPackageType = (userId, payload) =>
  api.post(`/managerpackagetypeupdate/${userId}`, payload);

export const updateManagerPermission = (managername, type, payload) =>
  api.post(`/manager/permission/${encodeURIComponent(managername)}/${type}`, payload);

export const getWithoutAssignService = (userId) =>
  api.get(`/withoutassignservice/${userId}`);

export const assignServiceManager = (payload) =>
  api.post('/assignservicemanager', payload);

export const unassignServiceManager = (userId, srvId) =>
  api.post(`/unassignservicemanager/${userId}/${srvId}`);

const COMMISSION_ROLE = {
  2: 'admin',
  3: 'franchise',
  4: 'dealer',
  5: 'subdealer',
};

export const updateAssignServiceCommission = (viewerRolesId, payload) => {
  const name = COMMISSION_ROLE[Number(viewerRolesId)] || 'admin';
  return api.post(`/assignserviceupdate${name}`, {
    ...payload,
    [`${name}Commission`]: payload.commission,
  });
};

export const topupManager = (sender, receiver, amount, tranId, paymentType, remarks, proofFile) => {
  const url = `/topup/${sender}/${receiver}/${amount}/${tranId}/${encodeURIComponent(paymentType)}/${encodeURIComponent(remarks || 'Topup')}`;
  if (!proofFile) {
    return api.post(url);
  }
  const fd = new FormData();
  fd.append('proof', proofFile);
  return api.post(url, fd, {
    headers: { 'Content-Type': 'multipart/form-data' },
  });
};

export const reverseTopupManager = (sender, receiver, amount, tranId, paymentType, remarks) =>
  api.post(
    `/topuprefund/${sender}/${receiver}/${amount}/${tranId}/${encodeURIComponent(paymentType || 'Cash')}/${encodeURIComponent(remarks || 'Reverse Topup')}`
  );

export const getManagerWalletLedger = (userId) =>
  api.post(`/manager/walletledger/${userId}`);

export const getManagerLedger = (userId) =>
  api.post(`/manager/ledger/${userId}`);

export const getManagerInvoiceList = (userId) =>
  api.post(`/manager/invoice/${userId}`);

export const getManagerCommissionReport = (userId, startDate, endDate, status = '0') =>
  api.post(`/manager/commission-report/${userId}/${startDate}/${endDate}/${status}`);

export const getDealerMovePreview = (userId) =>
  api.get(`/dealer/${userId}/move-preview`);

export const moveDealer = (userId, payload) =>
  api.post(`/dealer/${userId}/move`, payload);

export { getAssignedServices, getManagerPermission, getManagerSingle } from './api';
