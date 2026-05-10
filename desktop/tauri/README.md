# Tauri Desktop MVP (PHP Backend via `php -S`)

This is the first runnable desktop integration slice.
The web app remains source-of-truth while Tauri wraps it.

## What this setup does
1. Starts the PHP backend with `php -S 127.0.0.1:8765 -t public`.
2. Waits for health check at `/api/health`.
3. Opens Tauri window at `http://127.0.0.1:8765`.
4. Provides stop script for local backend process cleanup.
5. Writes startup diagnostics to `runtime/startup-status.json`.

## Files
- `scripts/start-php-backend.ps1` start + health check + PID file
- `scripts/stop-php-backend.ps1` stop by PID file
- `runtime/php-server.pid` process tracking
- `runtime/startup-status.json` startup state diagnostics
- `src-tauri/tauri.conf.json` Tauri dev URL wiring

## Dev prerequisites
- PHP CLI available in PATH (`php -v` should work)
- Node.js installed
- Tauri CLI available (`npx tauri -V`)

## Commands
Run from `desktop/tauri`:

```bash
npm run backend:start
npm run desktop:dev
```

Stop backend:

```bash
npm run backend:stop
```

## Notes
- This is intentionally incremental and reversible.
- Later phases can replace `php -S` with a packaged runtime strategy.
- Start script timeout is configurable (`-MaxAttempts`, `-SleepMs`).
