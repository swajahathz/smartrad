# CLAUDE.md

Guidance for Claude Code when working in this repository.

## What this is

**SmartRad API** — the Laravel 11 (PHP 8.2) JSON backend of an ISP billing / RADIUS management platform (`radius.smartispsolutions.net`). It manages subscribers, service packages, managers (resellers), recharges, ledgers/commissions, data-usage quotas, NAS devices, IP pools, complaints and reporting. It does **not** talk to FreeRADIUS directly — it pushes changes over HTTP to a separate RADIUS-side Laravel app.

The `README.md` is the stock Laravel readme; ignore it.

## Related projects (workspace scope)

Work only inside these paths (see `.cursor/rules/workspace-scope.mdc`):

| Path | Role |
|------|------|
| `/www/wwwroot/working_area/api` | **This repo** — JSON API |
| `/www/wwwroot/working_area/interface` | Laravel Blade frontend that calls this API. Has its own `AI_PROJECT_CONTEXT.md` (HRM scoping notes) |
| `/www/wwwroot/radius_laravel` | App on the RADIUS server; receives pushes like `/radreplyadd`, `/nasadd`, `/serviceadd`, `/sync-inventory`, `/subscriber_online_status/{id}` |
| `/www/wwwroot/smarterp` | ERP (`smarterp.smartispsolutions.net`) |

## Commands

```bash
php artisan migrate                 # migrate the DB in .env (radius_controller here)
php artisan route:list --path=api   # inspect endpoints
php artisan schedule:list           # scheduled jobs (defined in bootstrap/app.php)
./vendor/bin/pint                   # code style
```

There is **no `tests/` directory** — phpunit is configured but there are no tests. Verify changes with `php -l`, `php artisan route:list`, and manual requests.

React themes (served by this app, not by `interface`):

```bash
cd themes/fiberish && npm run dev     # :5173, proxies /api -> 127.0.0.1:8000
cd themes/fiberish && npm run build   # outputs straight into public/themes/fiberish
```
`themes/fiberbeam` is the same shape. `routes/web.php` serves `public/themes/{fiberish|fiberbeam}/index.html` for SPA routes.

## Architecture

### Layout
- `routes/api.php` (~560 lines) — almost all endpoints; everything is under `/api`.
- `routes/client_api.php` — key management (`auth:api`) and the public `/api/public/v1/*` read API (`client.api` middleware, `X-Api-Key` header or `Authorization: ApiKey …`). Loaded via `then:` in `bootstrap/app.php`.
- `app/Http/Controllers/Api/` — fat controllers holding most business logic. The big ones: `SubscriberController` (~170 KB), `UserController` (~100 KB, managers + login), `ServiceController`, `RadiusSyncController`, `PoolController`. Sub-folders: `reporting/`, `managerLedger/`, `subscriberLedger/`.
- `app/Services/` — extracted logic, mainly money flows: `UserTransactionService` (recharge → invoice, commission split, ledger, expiry update + push to RADIUS), `ManagerTransactionService`, refund services, `CommissionTransactionService`, `CashFlowService`, `CustomTaxCalculator`, bulk-update services, `HrmPermissionService`, sync/backup services.
- `app/Models/` — mostly thin Eloquent models over legacy `rc_*` tables with custom `$table`/`$primaryKey` (e.g. `RcSubscriber` → `rc_subscriber`, PK `subscriber_id`; `RcServer` → `rc_server_config`, PK `user_id`). Naming is inconsistent (`Rc_fin_userInvoice`, `datausage`, `hrm_roles`) — check the model file before assuming a name. Many queries use `DB::table()` directly.
- `app/Imports/` — maatwebsite/excel parsers for bulk subscriber import/updates.
- `app/Jobs/` — `RadiusSyncJob`, `BulkDeleteUsersJob`, `GdriveStorageSyncJob` (queue driver: `database`).

### Auth and roles
- Laravel Passport (`auth:api`). OAuth keys loaded from `app/secrets/oauth` (`AppServiceProvider`). Login is throttled (`throttle:login`, 5 per 10 min by name/IP).
- `users` holds credentials; `rc_managers` holds the manager profile keyed by `user_id`.
- `roles_id` hierarchy: `1` top-level system user, `2` Admin (tenant owner), `3` Franchise, `4` Dealer, `5` SubDealer, `6` Junior Dealer, `7` HRM staff user.
- Subscribers carry the whole ownership chain: `adminId`, `franchiseId`, `dealerId`, `subdealerId`, `juniordealerId`, `owner_id`. Manager tree lives in `rc_managers_hierarchy`. Visibility filtering is done by matching the caller's role to the right column (`getHierarchyColumnByRoleId()` helpers).
- **HRM users** (role 7) log in but receive a token for their parent manager (`create_id`). Clients then send `X-HRM-USER-ID`; `HrmPermissionService::resolve()` loads the `hrm_roles` row, and `hasPermission($perm, 'perm_xxx')` gates actions (returns `true` when no HRM context). Branch scoping uses `rc_branch` / `rc_branch_manager`.
- Non-HRM managers have per-user flags in `rc_managers_permission` (`perm_*` columns).
- `BlockFiberishMainAdmin` (appended to the `api` group) rejects role 2 when the request has `X-Portal: fiberish`.
- Admin domains / domain themes (`rc_admin_domain*`, `rc_domain_themes`) control which managers may log in on which domain and the login-page branding.

### RADIUS integration
Each admin has a row in `rc_server_config` (`api_url`, credentials). Controllers/services fetch it and call the RADIUS app with `Http::post($serverUrl . '/endpoint', …)`. When you change subscriber/service/NAS/pool state, check whether the matching push call also needs updating. `RadiusSyncPushService` does full reconciliation (NAS, policies, services, schedulers, VLANs).

### Multi-tenant databases
One codebase serves several tenant databases on separate deployments; each deployment runs plain `php artisan migrate` against its own `.env` database. Every schema change must therefore be a migration that is safe to run on all tenants (use `Schema::hasColumn` guards where the column may already exist).

### Scheduler (`bootstrap/app.php` → `withSchedule`)
Data-usage pulls every 10 min, quota limit checks and per-day usage every minute, daily/weekly/monthly/yearly resets, commission isolate release and pool-addon sync every 5 min, Google Drive MySQL backups and MySQL server sync (SFTP via phpseclib) every minute.

## Conventions

- **Do not change the fiberish theme (`themes/fiberish`, `public/themes/fiberish`) unless the user's request explicitly says `/fiberish`.** UI requests otherwise go to the `interface` Blade app.

- Responses are ad-hoc JSON, usually `['status' => 1|0, 'message' => …]` (public client API uses `success: true|false`). Match the shape the surrounding endpoint already returns — the `interface` and theme frontends depend on it.
- Validation is inline `$request->validate()`; no FormRequest classes.
- Route paths are mixed case/snake/kebab and some have typos (`subcriber`, `qouta`, `everyweak`). Keep existing names; frontends call them verbatim.
- Migrations are additive and date-prefixed; never edit an old one.
- Money-moving code (recharge, topup, refund, commission, ledger) should run inside DB transactions and keep invoice + ledger + commission rows consistent.
- Subscriber Info UI variants in the fiberish theme: see `.cursor/rules/subscriber-info-ui.mdc`.

## Gotchas

- Git history is a daily `Auto update: <date>` commit produced by `php artisan git:push` (`GitAutoPush`), which runs `git add .` and pushes to `origin main`. Anything left in the working tree gets committed — don't leave scratch files in the repo.
- `.env` is git-ignored, but the Passport private key in `app/secrets/oauth/` **is tracked**.
- `app/Http/kernel.php` is a leftover; middleware is configured in `bootstrap/app.php`.
- Stray files exist in `app/Http/Controllers/Api/` (`Untitled`, `api.code-workspace`, `SubscriberActive.php`) — not real controllers.
