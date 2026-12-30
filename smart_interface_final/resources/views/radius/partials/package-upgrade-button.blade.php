@php
    $hrm_perm = $hrm_perm ?? Session::get('hrm_perm');
    $upgradeSrvIdHint = (int)($subscriber[0]['srvid']['srvid'] ?? 0);
    $upgradeCardHint = (float)($subscriber[0]['card_amount'] ?? 0);
    $upgradeOptionCount = 0;
    if (is_array($ownerService ?? null) && !isset($ownerService['message'])) {
        foreach ($ownerService as $_srvRow) {
            if (! is_array($_srvRow)) {
                continue;
            }
            $sid = (int) ($_srvRow['srvid'] ?? 0);
            if ($sid === $upgradeSrvIdHint) {
                continue;
            }
            $pt = (float) ($_srvRow['total'] ?? $_srvRow['totalPrice'] ?? 0);
            if ($pt > $upgradeCardHint) {
                $upgradeOptionCount++;
            }
        }
    }
    $upgradeExpOk = \Carbon\Carbon::parse($subscriber[0]['expiration'])->startOfDay()->gte(\Carbon\Carbon::today());
    $canPackageUpgrade = is_null($hrm_perm) || (!empty($hrm_perm['perm_subs_package_upgrade']) && $hrm_perm['perm_subs_package_upgrade'] == 1);
@endphp
@if ($canPackageUpgrade)
@if(!empty($subscriber[0]['status']) && $subscriber[0]['status'] === 'active' && $upgradeExpOk && $upgradeOptionCount > 0)
  <button type="button" data-bs-toggle="modal" data-bs-target="#upgradeServiceModal" class="btn btn-info btn-raised-shadow btn-wave btn-sm">Upgrade</button>
@endif
@endif
