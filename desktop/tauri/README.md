# Tauri Wrapper Scaffold (Non-breaking)

This folder is a planning scaffold only. The current PHP web app remains the source of truth.

## Target MVP
- Keep BoNotes web app running as-is.
- Launch local PHP app from desktop shell.
- Open desktop window to local app URL.
- Reuse existing sessions, routes, and views while API surface grows.

## Suggested boot flow
1. Start local PHP runtime/server process.
2. Wait for health check at `/api/health`.
3. Open Tauri window to configured URL.
4. On exit, stop local server process.
