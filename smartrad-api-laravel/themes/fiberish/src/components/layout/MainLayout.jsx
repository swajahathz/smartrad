import { useCallback, useEffect } from 'react';
import { Outlet, useNavigate } from 'react-router-dom';
import Sidebar from './Sidebar';
import Header from './Header';
import Footer from './Footer';
import { toAsset } from '../../config/paths';

export default function MainLayout() {
  const navigate = useNavigate();

  const openSubscriberProfile = useCallback((username) => {
    if (!username) return;
    navigate(`/subscriber_info/${encodeURIComponent(username)}`);
  }, [navigate]);

  useEffect(() => {
    document.body.classList.add('sz-theme');
    document.documentElement.setAttribute('data-menu-styles', 'light');
    document.documentElement.setAttribute('data-theme-mode', 'light');
    document.documentElement.setAttribute('data-header-styles', 'light');
    return () => {
      document.body.classList.remove('sz-theme', 'sz-sidebar-open');
    };
  }, []);

  return (
    <>
      <div id="loader" style={{ display: 'none' }}>
        <img src={toAsset('assets/images/media/loader.svg')} alt="" />
      </div>

      <div className="sz-app">
        <div
          className="sz-sidebar-backdrop"
          onClick={() => document.body.classList.remove('sz-sidebar-open')}
          aria-hidden="true"
        />
        <Sidebar />
        <div className="sz-shell">
          <Header onSelectSubscriber={openSubscriberProfile} />
          <main className="sz-content">
            <Outlet />
          </main>
          <Footer />
        </div>
      </div>
    </>
  );
}
