import api from './api';

export const dashboardSearch = (query, limit = 10) =>
  api.post(`/dashboard_search/${encodeURIComponent(query)}/${limit}`);

export const dashboardSearchAllType = (type, query, limit, userId) =>
  api.get(`/dashboard_search_all_type/${type}/${encodeURIComponent(query)}/${limit}/${userId}`);
