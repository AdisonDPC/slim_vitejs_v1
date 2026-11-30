# slim_vitejs_v1
Slim_ViteJS_V1

## 🔧 Maintenance & Dependencies

> Last update: 2026-11-20

- **Node.js:** 26 LTS on the Mac and in the Docker container; `Shell/Unix/Update.sh` only warns if the version is not 26.
- **Dependency policy:** every package tracks its latest version. `Shell/Unix/Update.sh` installs `^N` of the current major; new majors are migrated one by one after testing them. Never run `npm audit fix`.
- **Reinstall from scratch (inside Docker):** `bash Shell/Unix/Update.sh` — backs up `composer.json` / `composer.lock` / `package.json` / `package-lock.json`, reinstalls composer (`:^N`) and npm (`@^N`, `--no-audit`) dependencies limited to their current major, approves pending npm install scripts and ends with `composer audit` and `npm audit --audit-level=moderate` (reports only).
- **Install scripts:** approved in `allowScripts` (`@parcel/watcher`, `fsevents`). After upgrading one of them, approve it again with `npm install-scripts approve <pkg>`.
- **Vite config:** uses `import.meta.dirname` instead of `__dirname`, as required by Vite's native config loader. Vite 8 (Rolldown): `build.rolldownOptions` instead of the deprecated `rollupOptions`; no `css.preprocessorOptions.scss.api` (removed). `vite-plugin-static-copy` 4 targets use `rename: { stripBase: N }` to keep the previous output layout; `vite-plugin-live-reload` 4 uses Vite's watcher.
- **Development server:** `composer serve` starts PHP's built-in server on `0.0.0.0:8000` (docroot `public/`) with 4 workers (`PHP_CLI_SERVER_WORKERS=4`), `memory_limit=256M` and `max_execution_time=60`. It is meant for development only; production uses NGiNX + PHP-FPM.
- **Credentials (GitHub repository):** the tracked `.env*` files only hold the local test database credentials, and `Shell/Unix/Update.sh` has no user/password variables (unlike the private V2 scripts). Never commit real credentials here.
- **Vite build:** static-copy targets whose source folder is missing are skipped with a console warning (`funcExistingTargets` in `vite.config.js`), and output file names no longer carry a build-order counter (`asset-[name]-[hash]`), so two builds of the same code produce the same files.
- **Errors:** HTTP errors (404, 405…) answer with their real status code and the app error pages, also in development with Whoops (`app/Middleware/kernel.php`, `app/Exception/Handler/HTML_Error_Handler.php`); any other exception still goes to Whoops / the 500 page.
- **Database routes:** the `db` service uses `App\Provider\DB\DB_Provider` and `Phrases_Controller` only reads the phrases file with the `txt` driver; `/phrases/*`, `/pokemon/*` and `/user/*` work with the `mysql`, `json` and `txt` drivers (each answers "Not … driver" when it does not apply). After updating `composer.lock`, run `composer install` inside Docker.
- **License:** MIT (`LICENSE`), now also declared in `composer.json` (`"license": "MIT"`), so `composer validate` no longer warns about it.
- **Change log:** see `docs/AI/history/ADPC_Conversational_Log_{EN,ES}_V1.1.0.md`.
