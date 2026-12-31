import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider } from './context/AuthContext';
import ProtectedRoute from './routes/ProtectedRoute';
import MainLayout from './components/layout/MainLayout';
import Login from './pages/Login';
import Dashboard from './pages/Dashboard';
import Subscriber from './pages/Subscriber';
import SubscriberAdd from './pages/SubscriberAdd';
import SubscriberInfo from './pages/SubscriberInfo';
import UpcomingExpire from './pages/UpcomingExpire';
import OnlineUsers from './pages/OnlineUsers';
import TopupInvoices from './pages/TopupInvoices';
import CommissionInvoices from './pages/CommissionInvoices';
import Commission from './pages/Commission';
import RechargeInvoices from './pages/RechargeInvoices';
import ManagerList, { defaultManagerSlug } from './pages/ManagerList';
import ManagerAdd from './pages/ManagerAdd';
import ManagerProfile from './pages/ManagerProfile';
import MyProfile from './pages/MyProfile';
import BadLogs from './pages/BadLogs';
import { basePath } from './config/paths';
import { useAuth } from './context/AuthContext';

function ManagerIndexRedirect() {
  const { rolesId, canCreateJunior } = useAuth();
  const slug = defaultManagerSlug(Number(rolesId), canCreateJunior);
  if (!slug) return <Navigate to="/dashboard" replace />;
  return <Navigate to={`/manager/${slug}`} replace />;
}

function HideFromJunior({ children }) {
  const { rolesId } = useAuth();
  if (Number(rolesId) === 6) return <Navigate to="/dashboard" replace />;
  return children;
}

/** Franchise, dealer, and subdealer only — enable or disable. */
function BulkActionRoute() {
  const { rolesId } = useAuth();
  if (![3, 4, 5].includes(Number(rolesId))) {
    return <Navigate to="/dashboard" replace />;
  }
  return <Subscriber listMode="all" bulkMode />;
}

export default function App() {
  return (
    <AuthProvider>
      <BrowserRouter basename={basePath || undefined}>
        <Routes>
          <Route path="/login" element={<Login />} />
          <Route
            element={
              <ProtectedRoute>
                <MainLayout />
              </ProtectedRoute>
            }
          >
            <Route path="/dashboard" element={<Dashboard />} />
            <Route path="/subscriber" element={<Subscriber listMode="all" />} />
            <Route path="/subscriber/bulk-action" element={<BulkActionRoute />} />
            <Route path="/subscriber/active" element={<Subscriber listMode="active" />} />
            <Route path="/subscriber/expire" element={<Subscriber listMode="expire" />} />
            <Route path="/subscriber/disable/active" element={<Subscriber listMode="disableActive" />} />
            <Route path="/subscriber/disable/expire" element={<Subscriber listMode="disableExpire" />} />
            <Route path="/subscriber/disable" element={<Subscriber listMode="disable" />} />
            <Route path="/subscriber/upcoming" element={<UpcomingExpire />} />
            <Route path="/subscriber/online" element={<OnlineUsers key="online" listMode="online" />} />
            <Route path="/subscriber/offline" element={<OnlineUsers key="offline" listMode="offline" />} />
            <Route path="/profile" element={<MyProfile />} />
            <Route path="/badlogs" element={<BadLogs />} />
            <Route path="/buglogs" element={<Navigate to="/badlogs" replace />} />
            <Route path="/subscriber/add" element={<SubscriberAdd />} />
            <Route path="/subscriber_info/:username" element={<SubscriberInfo />} />
            <Route path="/topup/invoices" element={<TopupInvoices />} />
            <Route path="/commission/invoices" element={<HideFromJunior><CommissionInvoices /></HideFromJunior>} />
            <Route path="/commission" element={<HideFromJunior><Commission /></HideFromJunior>} />
            <Route path="/recharge/invoices" element={<RechargeInvoices />} />
            <Route path="/manager/add" element={<ManagerAdd />} />
            <Route path="/manager/profile/:managername" element={<ManagerProfile />} />
            <Route path="/manager/:type" element={<ManagerList />} />
            <Route path="/manager" element={<ManagerIndexRedirect />} />
          </Route>
          <Route path="/" element={<Navigate to="/login" replace />} />
          <Route path="*" element={<Navigate to="/login" replace />} />
        </Routes>
      </BrowserRouter>
    </AuthProvider>
  );
}
