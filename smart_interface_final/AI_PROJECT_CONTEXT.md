# AI Project Context (Working Memory)

This file is a persistent quick-reference memory so future tasks can start fast without re-reading the full codebase.

## Repo Layout

- `api/` -> Laravel API backend
- `interface/` -> Laravel Blade frontend + controllers calling API

## Core Auth + Session Context

- API login returns:
  - `login_type` (`normal` or `HRM`)
  - `hrm_perm`
  - `hrm_user_id` (for HRM logins)
- Interface stores these in session in `AuthenticationController`.
- Frontend and interface controllers pass HRM context to API with header:
  - `X-HRM-USER-ID: <hrm_user_id>`

## HRM Restriction Model (Current)

- HRM allowed manager scope is built from branch mapping using:
  - `rc_managers.branch_id`
  - `rc_branch_manager` rows of that branch
- Logic per branch row:
  - Always include `m_id` itself.
  - If `all = 0` -> only `m_id`.
  - If `all = 1` -> include descendants from `rc_managers_hierarchy` using `m_role`:
    - `m_role = 3` -> descendants where `franchiseId = m_id`
    - `m_role = 4` -> descendants where `dealerId = m_id`
    - `m_role = 5` -> descendants where `subdealerId = m_id`
    - `m_role = 6` -> descendants where `juniordealerId = m_id`
- Final IDs are deduped and used as allowed manager IDs for filtering.

## API Files With HRM Scope Helpers

- `api/app/Http/Controllers/Api/UserController.php`
- `api/app/Http/Controllers/Api/SubscriberController.php`
- `api/app/Http/Controllers/Api/ManagersHierarchyController.php`

These contain helper methods similar to:
- `getHierarchyColumnByRoleId(...)`
- `getAllowedManagerIdsForHrm(...)`

## Interface Files Updated to Pass HRM Header

- `interface/app/Http/Controllers/radius/SubscriberController.php`
- `interface/app/Http/Controllers/radius/ImportController.php`
- `interface/app/Http/Controllers/radius/ReportsController.php`

And relevant blade AJAX calls for manager/subscriber/import/reports screens.

## Screens Already Covered for HRM Restrictions

- Subscriber pages (manager dropdown + data APIs)
- Manager list page
- Import Subscriber page
- Online Subscriber page
- Topup Invoices page
- Recharge Invoices pages:
  - `/recharge/invoices`
  - `/recharge/invoices/managerwise`
  - `/recharge/invoices/servicewise`

## Dashboard Auto-Refresh Feature (Implemented)

For online subscribers card:
- Dropdown options: `15 sec`, `30 sec`, `1 min`
- First load fetches immediately.
- Periodic refresh via selected interval.
- Smooth number animation now uses current displayed value -> new value (no reset to zero).
- Spinner/hide behavior kept mainly for first load.

Applied on:
- `interface/resources/views/radius/dashboards/admin/main.blade.php`
- `interface/resources/views/radius/dashboards/franchise/main.blade.php`
- `interface/resources/views/radius/dashboards/dealer/main.blade.php`
- `interface/resources/views/radius/dashboards/subdealer/main.blade.php`

## UI Enhancements Done

File:
- `interface/resources/views/radius/manager/admin/subscriber_ajax.blade.php`

Changes:
- `Manager` dropdown searchable via Select2.
- `Service` dropdown searchable via Select2.
- Width fixes for select2 wrappers.
- Smaller responsive text for service dropdown options.
- Search placeholders:
  - `Search Manager`
  - `Search Service`

## Conventions To Reuse

- Keep normal login behavior unchanged.
- Apply HRM filtering only when `X-HRM-USER-ID` is present and valid.
- Prefer API-level enforcement (not only UI filtering).
- For frontend AJAX, always pass `Authorization` and HRM header when HRM session exists.

## Future Maintenance

When new manager-filtered screens are added:
1. Ensure interface request passes `X-HRM-USER-ID` when HRM.
2. Ensure API endpoint applies allowed manager scope.
3. Keep this file updated with new files and behavior changes.

