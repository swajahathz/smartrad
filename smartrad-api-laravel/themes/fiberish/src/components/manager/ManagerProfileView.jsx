import { useState } from 'react';
import { Link } from 'react-router-dom';
import { toAsset } from '../../config/paths';
import { capitalizeName } from '../../utils/subscriberHelpers';
import Modal from '../ui/Modal';
import {
  EditInfoTab,
  InvoicesTab,
  OverviewTab,
  PackageTypeTab,
  PermissionsTab,
  ReverseTopupTab,
  ServicesTab,
  SubscribersTab,
  TopupTab,
  WalletLedgerTab,
  ManagerLedgerTab,
  CommissionReportTab,
} from './ManagerProfileTabs';

function TabContent({ activeTab, props }) {
  const {
    manager,
    form,
    setFormField,
    saveProfile,
    saving,
    canEdit,
    canViewPass,
    canAssignService,
    canEditService,
    canEditPackage,
    canEditPerm,
    permission,
    viewerRolesId,
    syncCount,
    syncMap,
    filterMismatchOnly,
    setActiveTab,
    setFilterMismatchOnly,
    showMessage,
    reloadManager,
    reloadPermission,
  } = props;

  switch (activeTab) {
    case 'overview':
      return (
        <OverviewTab
          manager={manager}
          syncCount={syncCount}
          onOpenSubscribers={() => {
            setFilterMismatchOnly(true);
            setActiveTab('subscribers');
          }}
        />
      );
    case 'edit':
      return (
        <EditInfoTab
          manager={manager}
          form={form}
          setForm={setFormField}
          canEdit={canEdit}
          canViewPass={canViewPass}
          saving={saving}
          onSave={saveProfile}
          onMessage={showMessage}
        />
      );
    case 'subscribers':
      return (
        <SubscribersTab
          manager={manager}
          filterMismatchOnly={filterMismatchOnly}
          syncMap={syncMap}
          onMessage={showMessage}
        />
      );
    case 'services':
      return (
        <ServicesTab
          manager={manager}
          viewerRolesId={viewerRolesId}
          canAssign={canAssignService}
          canEdit={canEditService}
          onMessage={showMessage}
        />
      );
    case 'invoices':
      return <InvoicesTab manager={manager} onMessage={showMessage} />;
    case 'wallet_ledger':
      return <WalletLedgerTab manager={manager} onMessage={showMessage} />;
    case 'manager_ledger':
      return <ManagerLedgerTab manager={manager} onMessage={showMessage} />;
    case 'commission_report':
      return <CommissionReportTab manager={manager} onMessage={showMessage} />;
    case 'package_type':
      return (
        <PackageTypeTab
          manager={manager}
          canEdit={canEditPackage}
          onMessage={showMessage}
          onReload={reloadManager}
        />
      );
    case 'permissions':
      return (
        <PermissionsTab
          manager={manager}
          permission={permission}
          canEdit={canEditPerm}
          onMessage={showMessage}
          onReload={reloadPermission}
        />
      );
    default:
      return null;
  }
}

export default function ManagerProfileView({
  manager,
  roleName,
  activeTab,
  setActiveTab,
  visibleTabs,
  form,
  setFormField,
  saveProfile,
  saving,
  canEdit,
  canViewPass,
  canAssignService,
  canEditService,
  canEditPackage,
  canEditPerm,
  permission,
  viewerRolesId,
  senderId,
  syncCount,
  syncMap,
  filterMismatchOnly,
  setFilterMismatchOnly,
  showMessage,
  reloadManager,
  reloadPermission,
  enabled,
  macLock,
  busy,
  toggleEnable,
  toggleMacLock,
  onJump,
  canJump,
  jumping,
  onRefresh,
  onSyncAll,
  syncing,
  onKick,
  kicking,
  canKickSync,
  canMove,
  onMove,
  isAdmin,
  canTopup,
  canReverse,
  isPendingApproval = false,
  onApprove,
  onDeletePending,
}) {
  const [moneyModal, setMoneyModal] = useState(null); // 'topup' | 'reverse' | null

  const tabProps = {
    manager,
    roleName,
    form,
    setFormField,
    saveProfile,
    saving,
    canEdit,
    canViewPass,
    canAssignService,
    canEditService,
    canEditPackage,
    canEditPerm,
    permission,
    viewerRolesId,
    senderId,
    syncCount,
    syncMap,
    filterMismatchOnly,
    setActiveTab,
    setFilterMismatchOnly,
    showMessage,
    reloadManager,
    reloadPermission,
  };

  return (
    <div className="sid6-page mip-page">
      <nav className="sid6-crumb">
        <Link to="/manager"><i className="ri-arrow-left-s-line" /> Managers</Link>
        <span>/</span>
        <strong>{manager.managername}</strong>
      </nav>

      <div className="sid6-grid">
        <aside className="sid6-col-left">
          <div className="sid6-card sid6-profile mip-profile-card">
            <div className="mip-role-ribbon" aria-label={roleName}>
              <span>{roleName}</span>
            </div>

            <div className="sid6-profile-top">
              <label className="sid6-switch sid6-switch-top">
                <input
                  type="checkbox"
                  checked={!!enabled}
                  disabled={busy === 'enable'}
                  onChange={(e) => toggleEnable(e.target.checked)}
                />
                <span className="sid6-switch-ui" />
                <span>{enabled ? 'Enabled' : 'Disabled'}</span>
              </label>
              {isAdmin && (
                <label className="sid6-switch sid6-switch-top">
                  <input
                    type="checkbox"
                    checked={!!macLock}
                    disabled={busy === 'mac'}
                    onChange={(e) => toggleMacLock(e.target.checked)}
                  />
                  <span className="sid6-switch-ui" />
                  <span>Mac Lock</span>
                </label>
              )}
            </div>

            <div className={`sid6-avatar ${enabled ? 'on' : 'off'}`}>
              <img src={toAsset('assets/images/user.jpg')} alt="" />
            </div>
            <h1>
              {capitalizeName(manager.firstname)} {capitalizeName(manager.lastname)}
            </h1>
            <p className="sid6-handle">@{manager.managername}</p>

            <div className="sid6-flags">
              {isPendingApproval
                ? <span className="sid6-flag bad">Approval required from admin</span>
                : enabled
                  ? <span className="sid6-flag live">Active</span>
                  : <span className="sid6-flag bad">Disabled</span>}
            </div>

            <div className="mip-balance-box">
              <div className="mip-balance-main">
                <em>Wallet Balance</em>
                <strong>{manager.balance ?? '0'}</strong>
                <small>PKR</small>
              </div>
              {(canTopup || canReverse) && (
                <div className="mip-balance-actions">
                  {canTopup && (
                    <button
                      type="button"
                      className="mip-bal-btn is-topup"
                      onClick={() => setMoneyModal('topup')}
                    >
                      <i className="ri-add-circle-line" />
                      Topup
                    </button>
                  )}
                  {canReverse && (
                    <button
                      type="button"
                      className="mip-bal-btn is-reverse"
                      onClick={() => setMoneyModal('reverse')}
                    >
                      <i className="ri-arrow-go-back-line" />
                      Reverse
                    </button>
                  )}
                </div>
              )}
            </div>

            {isAdmin && (
              <button
                type="button"
                className={`mip-sync-box ${Number(syncCount) > 0 ? 'is-bad' : 'is-ok'}`}
                onClick={() => {
                  if (Number(syncCount) > 0) {
                    setFilterMismatchOnly(true);
                    setActiveTab('subscribers');
                  } else {
                    setFilterMismatchOnly(false);
                    showMessage('success', 'All users are synced.');
                  }
                }}
              >
                <span>
                  <b>Sync Issues</b>
                  <small>{Number(syncCount) > 0 ? 'click to filter' : 'all synced'}</small>
                </span>
                <strong>{syncCount ?? '—'}</strong>
              </button>
            )}

            <div className="mip-side-actions">
              <button type="button" className="sid6-btn sid6-blue" onClick={onRefresh}>
                <i className="ri-refresh-line" />
                <span>Refresh</span>
              </button>
              {canKickSync && (
                <>
                  <button
                    type="button"
                    className="sid6-btn sid6-red"
                    disabled={syncing}
                    onClick={onSyncAll}
                  >
                    <i className="ri-refresh-line" />
                    <span>{syncing ? 'Syncing…' : 'Sync all'}</span>
                  </button>
                  <div className="mip-kick-group">
                    <button type="button" className="sid6-btn sid6-orange" disabled={!!kicking}>
                      <i className="ri-logout-box-r-line" />
                      <span>{kicking ? 'Kicking…' : 'Kick'}</span>
                    </button>
                    <div className="mip-kick-menu">
                      <button type="button" onClick={() => onKick('all')}>Kick all</button>
                      <button type="button" onClick={() => onKick('expire')}>Kick expire</button>
                      <button type="button" onClick={() => onKick('active_disable')}>Kick active disable</button>
                    </div>
                  </div>
                </>
              )}
              {canMove && (
                <button type="button" className="sid6-btn sid6-cyan" onClick={onMove}>
                  <i className="ri-arrow-left-right-line" />
                  <span>Move</span>
                </button>
              )}
              {isAdmin && isPendingApproval && (
                <>
                  <button
                    type="button"
                    className="sid6-btn sid6-teal"
                    disabled={busy === 'approve'}
                    onClick={onApprove}
                  >
                    <i className="ri-checkbox-circle-line" />
                    <span>{busy === 'approve' ? 'Approving…' : 'Approve'}</span>
                  </button>
                  <button
                    type="button"
                    className="sid6-btn sid6-red"
                    disabled={busy === 'delete'}
                    onClick={onDeletePending}
                  >
                    <i className="ri-delete-bin-line" />
                    <span>{busy === 'delete' ? 'Deleting…' : 'Delete'}</span>
                  </button>
                </>
              )}
              {canJump && (
                <button type="button" className="sid6-btn sid6-teal" disabled={jumping} onClick={onJump}>
                  <i className="ri-login-circle-line" />
                  <span>{jumping ? 'Jumping…' : 'Jump'}</span>
                </button>
              )}
              <Link to="/manager" className="sid6-btn sid6-slate">
                <i className="ri-arrow-go-back-line" />
                <span>Back to list</span>
              </Link>
            </div>
          </div>
        </aside>

        <section className="sid6-col-right">
          <div className="sid6-card sid6-workspace">
            <div className="sid6-tabs">
              {visibleTabs.map((tab) => (
                <button
                  key={tab.id}
                  type="button"
                  className={activeTab === tab.id ? 'active' : ''}
                  onClick={() => {
                    if (tab.id === 'subscribers') setFilterMismatchOnly(false);
                    setActiveTab(tab.id);
                  }}
                >
                  <i className={tab.icon} />
                  {tab.label}
                </button>
              ))}
            </div>
            <div className="sid6-panel">
              <TabContent activeTab={activeTab} props={tabProps} />
            </div>
          </div>
        </section>
      </div>

      <Modal
        show={moneyModal === 'topup'}
        onClose={() => setMoneyModal(null)}
        title="Wallet Topup"
        size="modal-dialog-centered"
        bodyClassName="mip-money-modal-body"
      >
        {moneyModal === 'topup' && (
          <TopupTab
            key={`topup-${manager.user_id}`}
            manager={manager}
            senderId={senderId}
            onMessage={showMessage}
            onDone={reloadManager}
            compact
          />
        )}
      </Modal>

      <Modal
        show={moneyModal === 'reverse'}
        onClose={() => setMoneyModal(null)}
        title="Reverse Topup"
        size="modal-dialog-centered"
        bodyClassName="mip-money-modal-body"
      >
        {moneyModal === 'reverse' && (
          <ReverseTopupTab
            key={`reverse-${manager.user_id}`}
            manager={manager}
            senderId={senderId}
            onMessage={showMessage}
            onDone={reloadManager}
            compact
          />
        )}
      </Modal>
    </div>
  );
}
