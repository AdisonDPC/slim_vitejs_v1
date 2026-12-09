# slim_vitejs_v1
Slim_ViteJS_V1

## 🔑 `Shell` script variables (users and password)

The `Shell/Unix` scripts no longer have the password or the users (`USER_ROOT`, `USER_SSH`, `USER_FTP`) written in them: each machine keeps them in `~/.adpc/shell.env`, which never goes to git. Model: `Shell/Unix/shell.env.example`. Guide: `docs/AI/guides/ADPC_Shell_Env_Guide_EN_V1.0.0.md`.

| Where | What to do |
|---|---|
| New Mac or server (once) | `bash Shell/Unix/Init.Shell-Env.sh`: creates `~/.adpc/shell.env` (mode 600), asks for the users and for the password without showing it |
| Change the users or the password, or check | `bash Shell/Unix/Init.Shell-Env.sh --users` / `--password` / `--check` |
| Docker | Nothing: `Init.Docker.sh` uses the defaults (`GROUP` = `www-data`) |
| `Init`, `Clean`, `Backup_SQL` | They need the users; without them they stop with a clear error (`--users` adds them) |
| A value for one run only | `USER_SSH=other bash Shell/Unix/Init.Remote.sh` |

## 🔧 Maintenance & Dependencies

> Last update: 2026-12-01

- **Node.js:** 26 LTS on the Mac and in the Docker container; `Shell/Unix/Update.sh` only warns if the version is not 26.
- **Dependency policy:** every package tracks its latest version. `Shell/Unix/Update.sh` installs `^N` of the current major; new majors are migrated one by one after testing them. Never run `npm audit fix`.
- **Reinstall from scratch (inside Docker):** `bash Shell/Unix/Update.sh` — backs up `composer.json` / `composer.lock` / `package.json` / `package-lock.json`, reinstalls composer (`:^N`) and npm (`@^N`, `--no-audit`) dependencies limited to their current major, approves pending npm install scripts and ends with `composer audit` and `npm audit --audit-level=moderate` (reports only).
- **Docker start-up:** on every container start, `Shell/Unix/Init.Docker.sh` runs `npm ci` (reinstalls `node_modules` with the container's Linux binaries), `composer install` (`vendor` in sync with `composer.lock`) and `composer run-script env-dev`.
- **Docker container:** `adpc_nginx_php_50` in `Docker_NGiNX_PHP_V1/Run/Run_Custom_01.sh` (`site.32.docker.com`, since 2026-12-01): HTTP `8340`, HTTPS `4475`, Vite `8342`. In `.env` / `.env.dev`, `APP_URL=http://site-slim-vite-01.localhost`.
- **Install scripts:** approved in `allowScripts` (`@parcel/watcher`, `fsevents`). After upgrading one of them, approve it again with `npm install-scripts approve <pkg>`.
- **Vite config:** uses `import.meta.dirname` instead of `__dirname`, as required by Vite's native config loader. Vite 8 (Rolldown): `build.rolldownOptions` instead of the deprecated `rollupOptions`; no `css.preprocessorOptions.scss.api` (removed). `vite-plugin-static-copy` 4 targets copy `src/template/*` to `build/assets/template/*` without `rename` (the path the template views use; with `stripBase` a rebuild left the template without CSS, fonts or images); `vite-plugin-live-reload` 4 uses Vite's watcher.
- **Assets and Vite (`app/Tool/Tool_ViteJS.php`):** the controllers build the object with `Tool_ViteJS::mtdFromEnvironment($aEnvironment)`. Vite only counts as running in `devel` and when its port (`VITE_SERVER_PORT`, inside the container) answers; otherwise the page uses `public/build`. `mtdAssetURL('image/static/…')` serves the image from `src/` while Vite is running and, otherwise, the compiled file of the manifest (`mtdAssetBuildURL()` always returns the compiled one). The `/pokemon/*` images (`src/image/static/pokemon`) work the same way. The views no longer dump `$_ENV` / `$_SERVER` with Kint: they hold the database credentials.
- **Development server:** `composer serve` starts PHP's built-in server on `0.0.0.0:8000` (docroot `public/`) with 4 workers (`PHP_CLI_SERVER_WORKERS=4`), `memory_limit=256M` and `max_execution_time=60`. It is meant for development only; production uses NGiNX + PHP-FPM.
- **Credentials (GitHub repository):** the tracked `.env*` files only hold the local test database credentials, and the `Shell/Unix` scripts have no user names or password written in them (`~/.adpc/shell.env`, see "`Shell` script variables"). Never commit real credentials here.
- **Vite build:** static-copy targets whose source folder is missing are skipped with a console warning (`funcExistingTargets` in `vite.config.js`), and output file names no longer carry a build-order counter (`asset-[name]-[hash]`), so two builds of the same code produce the same files.
- **Errors:** HTTP errors (404, 405…) answer with their real status code and the app error pages, also in development with Whoops (`app/Middleware/kernel.php`, `app/Exception/Handler/HTML_Error_Handler.php`); any other exception still goes to Whoops / the 500 page.
- **Database routes:** the `db` service uses `App\Provider\DB\DB_Provider` and `Phrases_Controller` only reads the phrases file with the `txt` driver; `/phrases/*`, `/pokemon/*` and `/user/*` work with the `mysql`, `json` and `txt` drivers (each answers "Not … driver" when it does not apply). After updating `composer.lock`, run `composer install` inside Docker.
- **License:** MIT (`LICENSE`), now also declared in `composer.json` (`"license": "MIT"`), so `composer validate` no longer warns about it.
- **Change log:** see `docs/AI/history/ADPC_Conversational_Log_{EN,ES}_V1.4.0.md`.
