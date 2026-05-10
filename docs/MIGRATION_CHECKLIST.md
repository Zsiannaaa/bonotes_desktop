# BoNotes Desktop-First Migration Checklist

## Phase 1: Localhost-hardening
- [x] Add `.env`-based config loader (`APP_ENV`, `APP_BASE_URL`, DB values).
- [x] Centralize URL generation with `url()` and `asset_url()` helpers.
- [x] Remove root-absolute route assumptions in views/layouts/js.
- [x] Make redirects BASE_URL-aware.
- [x] Add request path helper for active nav state under subfolder paths.
- [ ] Manual browser smoke test on `http://localhost/bonotes-desktop/public`.

## Phase 2: API surface + auth/session strategy
- [x] Add starter JSON API routes (`/api/health`, `/api/notes`, `/api/notes/@id`).
- [ ] Introduce API controller layer for consistency and versioning (`/api/v1/*`).
- [ ] Add standardized API error envelope and validation responses.
- [ ] Add session-backed API auth compatibility strategy for desktop WebView.
- [ ] Add CSRF strategy split: form CSRF (web) vs token/cookie policy (API).

## Phase 3: Desktop shell integration
- [x] Scaffold Tauri planning directory without touching current PHP runtime.
- [ ] Choose runtime approach:
  - Embedded PHP runtime + local server process.
  - Bundled Apache/PHP in sidecar mode.
- [ ] Add shell launcher to boot PHP server and point Tauri window to local URL.
- [ ] Add desktop-safe filesystem paths for uploads/logs.

## Phase 4: Packaging and updater strategy
- [ ] Define per-OS build pipeline and signing prerequisites.
- [ ] Introduce environment-specific build config (`dev`, `staging`, `prod`).
- [ ] Plan data migration/update backups before app upgrades.
- [ ] Configure Tauri updater channel strategy and rollback path.

## Sanity checks per phase
- Run `php -l` on all PHP files after each phase.
- Verify core screens: welcome, dashboard, notes CRUD, categories, labels, uploads.
- Verify API endpoints return valid JSON and expected status codes.
