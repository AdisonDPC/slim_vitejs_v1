# ADPC Conversational Log — Slim_ViteJS_V1
**Version:** V1.3.0  
**Date:** 2026-12-01  
**Language:** English  
**Project:** Slim_ViteJS_V1  
**Author:** Adison Daniel Pérez Caraballo  
**Follows:** V1.2.0

---

## Session V1.3.0 — 2026-12-01

### Context

Multi-project session started from the `I_Offertator_V1` VS Code workspace (session 44 of the Docker history): full review of the 7 Slim projects, like the L11 one.

### 1. Full review

**User request:** review the Slim projects as was done with the L11 ones and then apply the proposal: missing containers, Vite assets, Pokémon images, security and dependencies.

**Findings in this project:**
- `composer audit`: 9 new `twig/twig` security advisories (November 23 and 24, sandbox bypasses), fixed in 3.31.1. `npm audit` found no vulnerabilities.
- `src/view/php/vitejs.php` dumped `$aPage['aEnvironment']` (= `$_ENV`) with Kint.
- `app/Tool/Tool_ViteJS.php` still lacked the 3 fixes made in `PHP_ViteJS` in session 42 and the real Vite detection: in `devel` Vite counted as running even when it was not, so the pages asked the Vite port for their JavaScript and ended up without scripts.
- `/vitejs/controller` answered 500: `ViteJS_Controller` used `$cViteJS` without creating it.
- The `/pokemon/*` images (151) were broken: the view pointed to `/assets/img/NNN.png`, which does not exist in the Vite projects; the images live in `src/image/static/pokemon` and are already in the manifest through the `import.meta.glob` of `app.js`.
- `vite.config.js`: 6 `vite-plugin-static-copy` targets with `rename: { stripBase: 1 }` put the template in `build/assets/{css,js,fonts…}`, but the views look for it in `build/assets/template/…`. No view of this project uses the template, so it went unnoticed.
- It had no Docker container and no block in any `Run_*.sh`.

**Changes:**
- **New container** `adpc_nginx_php_50` in `Docker_NGiNX_PHP_V1/Run/Run_Custom_01.sh` (`site.32.docker.com`, type `slim`): HTTP `8340`, HTTPS `4475`, Vite `8342`, following the every-6th numbering. Also in `Stop/Stop_Custom_01.sh`. The user approved the ports; `Stop_Custom_01.sh` and `Run_Custom_01.sh` were run and the 20 containers started.
- **`.env` and `.env.dev`** (`.env.prod` untouched): `APP_URL=http://site-slim-vite-01.localhost`; `VITE_SERVER_ORIGIN_PORT` and `VITE_SERVER_HMR_CLIENT_PORT` = `8342` (was `8288`, the `Slim_Wipei_V1` one) and `VITE_SERVER_HMR_HOST=site-slim-vite-01.localhost`; the V2 database (`192.168.1.253:6627`, `DB_SLM_TEST_V1`) with the test user, without copying the V2 credentials (GitHub repository), as in `PHP_ViteJS_V1`.
- **`Shell/Unix`:** `Init.Docker.sh`, `Init.Devel.sh`, `Init.Remote.sh`, `Init.Shell-Env.sh` and `shell.env.example` copied from the V2 (no user names or password), so the container installs `vendor` (and `node_modules`) on start-up. New guide `docs/AI/guides/ADPC_Shell_Env_Guide_{ES,EN}_V1.0.0.md`.
- **`app/Tool/Tool_ViteJS.php`:** the fixed `PHP_ViteJS` version (with `namespace App\Tool`): `mtdGetEntry()`, `mtdSetProperties()` and `mtdEntryExists()` fixed, `mtdInlineJS()` with several entries, no warning when there is no build manifest, `mtdPortIsOpen()`. New `mtdFromEnvironment($aEnvironment)`: Vite only counts as running in `devel` and when its port (`VITE_SERVER_PORT`) answers inside the container; otherwise `public/build` is used. `mtdAssetURL()` serves the file from `src/` while Vite is running and the compiled one otherwise (`mtdAssetBuildURL()` always returns the compiled one; `mtdAssetSource()` stays as an alias). The manifest is read once per object (pages ask for more than 1,000 assets).
- **1 constructions** `new Tool_ViteJS(…, $aEnvironment['APP_ENV'] == 'devel')` in controllers and routes → `Tool_ViteJS::mtdFromEnvironment($aEnvironment)`.
- **`ViteJS_Controller`:** creates `$cViteJS` with `mtdFromEnvironment()`; `/vitejs/controller` answers 200.
- **Kint:** `d($aPage['aEnvironment'], …)` in `vitejs.php` commented out with the reason in English; `vitejs.php` still dumps the `Tool_ViteJS` properties and the manifest.
- **Pokémon:** the `/pokemon/all/*` controller and closure pass `cViteJS` to the view; `pokemons.php` and `pokemons.twig` use `mtdAssetURL('image/static/pokemon/NNN.png')`.
- **`vite.config.js`:** the 6 `rename: { stripBase: 1 }` removed (as in `Slim_Wipei_V1`): the template is back in `build/assets/template/…`.
- **`public/build` rebuilt** inside the container (`npm run build`, Vite 8.3.8): 157 old files deleted and 159 new ones (the hashes change). No password in it (checked without printing it).
- **`composer update`** inside the container, same majors: `twig/twig` 3.30.0 → 3.31.1, `slim/slim` 4.15.3 → 4.16.0, `illuminate/*` 13.43.0 → 13.44.1, `guzzlehttp/psr7` 3.6.0, `nyholm/psr7` 1.8.3, `vlucas/phpdotenv` 5.8.1, `symfony/translation` and `symfony/clock` 8.2.0. `composer audit` clean.
- **README:** "Docker" and "`Shell` script variables" sections, Docker start-up, container, assets and Vite, static-copy without `stripBase`, date and link to this log.

**Check** (in its container; before, on copies with temporary containers, already removed):
- 23 GET routes: 19 answer 200, 4 answer 500 (`/user/*` and `/pokemon/*`: the local MariaDB has no `testuser`, the test user of the GitHub repository; not a code bug). Unknown route 404, `POST /` 405 and HTTPS 200.
- Without Vite: 0 references to the Vite port and no broken local asset (the 151 Pokémon images and the template included). With `npm run dev` (tested in Limitless and `Slim_ViteJS_V2`): Vite client, entry and `src/` images through the published port, all 200; once stopped, back to the build.
- `php -l` clean in `app` and `src`. The home and `vitejs` pages no longer contain `DB_PASSWORD`.

**Pending:** change the database and server password (it is still in the git history), and commit.

- No commit was made.

### 2. Traefik

**User request:** review the Slim sites already in Traefik, prepare the missing ones following how they are built, put the configuration in Traefik V2 too and test everything.

**Changes:** new `traefik_site_slim_vite_01.yaml` (`site-slim-vite-01.localhost`, same shape as `traefik_site_limitless_01.yaml`); it is now in `Custom_01` and `Custom_02` of `Docker_Traefik_V1/Config` and `Docker_Traefik_V2/Config`.

**Check:** `http://site-slim-vite-01.localhost` and `https://…` through the running Traefik: the same answers on every route and asset as through the direct port. The V2 configuration was tested in a temporary Traefik (200 over HTTP and HTTPS, 404 on an unknown route). The TCP router uses `tcp-ws`, like the template, and Traefik disables it because that entrypoint does not exist (Pending 6.2); HTTP is not affected.

- No commit was made.

---

### End of Session: 2026-12-01
