# ADPC Conversational Log — Slim_ViteJS_V1
**Version:** V1.2.0  
**Date:** 2026-11-30  
**Language:** English  
**Project:** Slim_ViteJS_V1  
**Author:** Adison Daniel Pérez Caraballo  
**Follows:** V1.1.0

---

## Session V1.2.0 — 2026-11-30

Multi-project session started from the `I_Offertator_V1` VS Code workspace (session 43 of the Docker history).

### 1. Nomenclatura: `func` / `proc` / `mtd`

**User request:** functions are named `funcName`, procedures `procName` and methods `mtdName` (never `fn`); review what was done and rename `Init.ShellEnv.sh` to `Init.Shell-Env.sh`.

**Changes in this project:**
- **`vite.config.js`:** `fnExistingTargets` → `funcExistingTargets` (standalone function: `func` prefix, never `fn`). README updated.
- **`app/Exception/Handler/HTML_Error_Handler.php`:** the private method `getTemplate` (added in an earlier session) → `mtdGetTemplate`. The methods the class already had (`getExceptionDetail`, `getHandler`) were not touched.

**Verification:** `node --check` and loading `vite.config.js` pass; `php -l` without errors.

### 2. Security check before the GitHub commit

**User's request:** check that the `slim_vitejs_v1` commit is safe (no Shell user or password, `.env` with the test password) and fix `slim_vitejs_v1`.

**Changes in this project:**
- `public/build/assets/js/entry-app-1-7726ef37.js` (on GitHub since the first commit, 11/12/2025) had the **real** server user and password in two `console.log`: only those two statements removed (`node --check` passes; the rest of the bundle unchanged). Not rebuilt because `package.json` asks for Vite 8 while `node_modules`/`package-lock.json` are still on Vite 4.4.9 (project without a container).
- `src/js/app.js`: `console.log(__DB_USERNAME__)` and `console.log(__DB_PASSWORD__)` commented, with the warning not to log credentials (as in `PHP_ViteJS_V1`).
- Checked what will be pushed: no user name or password; the `.env` files use `testuser` with the test password and do not change.

**For the user (urgent):** change that password on the server and in the database (it is published) and update it with `bash Shell/Unix/Init.Shell-Env.sh --password`. Pending 5.7 of `Docker/AI`.

- No commit was made.

---

### End of Session: 2026-11-30
