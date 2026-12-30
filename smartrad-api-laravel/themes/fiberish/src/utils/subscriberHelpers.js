export const readonlyStyle = { backgroundColor: '#1e3fb32e' };

export function formatCreatedAt(value) {
  if (!value) return '—';
  return new Date(value).toLocaleString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hour12: true,
  });
}

export function toGb(mb) {
  return parseFloat(((mb || 0) / 1024).toFixed(1));
}

export function genTranId() {
  const arr = new Uint8Array(6);
  crypto.getRandomValues(arr);
  return Array.from(arr, (b) => b.toString(16).padStart(2, '0')).join('');
}

export function getOwnerRolesId(sub) {
  const ownerId = Number(sub.owner_id);
  if (!ownerId) return 2;
  if (ownerId === Number(sub.juniordealerId)) return 6;
  if (ownerId === Number(sub.subdealerId)) return 5;
  if (ownerId === Number(sub.dealerId)) return 4;
  if (ownerId === Number(sub.franchiseId)) return 3;
  if (ownerId === Number(sub.adminId)) return 2;
  return 2;
}

export function capitalizeName(value) {
  if (!value) return '';
  return value.charAt(0).toUpperCase() + value.slice(1);
}

export function isOnline(onlinestatus) {
  return onlinestatus === 1 || onlinestatus === '1';
}

export function formatBytes(bytes) {
  const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
  const value = parseFloat(bytes || 0);
  if (!value) return '0 B';
  const i = Math.floor(Math.log(value) / Math.log(1024));
  return `${(value / 1024 ** i).toFixed(2)} ${sizes[i]}`;
}

export function formatLiveDuration(startTimeStr) {
  const startTime = new Date(startTimeStr);
  if (Number.isNaN(startTime.getTime())) return '—';
  let diff = Date.now() - startTime.getTime();
  if (diff < 0) diff = 0;
  let seconds = Math.floor(diff / 1000);
  let minutes = Math.floor(seconds / 60);
  let hours = Math.floor(minutes / 60);
  const days = Math.floor(hours / 24);
  seconds %= 60;
  minutes %= 60;
  hours %= 24;
  let text = '';
  if (days > 0) text += `${days}d `;
  if (hours > 0 || days > 0) text += `${hours}h `;
  if (minutes > 0 || hours > 0 || days > 0) text += `${minutes}m `;
  text += `${seconds}s`;
  return text.trim();
}

export function roleLabel(rolesId) {
  const map = { 2: 'Admin', 3: 'Franchise', 4: 'Dealer', 5: 'Subdealer', 6: 'Junior Dealer' };
  return map[Number(rolesId)] || 'Manager';
}

export { STORAGE_BASE_URL } from '../config/api';
