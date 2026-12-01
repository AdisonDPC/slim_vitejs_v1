# ADPC Bitácora Conversacional — Slim_ViteJS_V1
**Versión:** V1.3.0  
**Fecha:** 2026-12-01  
**Idioma:** Español  
**Proyecto:** Slim_ViteJS_V1  
**Autor:** Adison Daniel Pérez Caraballo  
**Continúa:** V1.2.0

---

## Sesión V1.3.0 — 2026-12-01

### Contexto

Sesión multiproyecto iniciada desde el workspace de VS Code de `I_Offertator_V1` (sesión 44 del historial de Docker): revisión completa de los 7 proyectos Slim, como la de los L11.

### 1. Revisión completa

**Petición del usuario:** revisar los proyectos Slim como se hizo con los L11 y, después, aplicar la propuesta: contenedores que faltaban, recursos de Vite, imágenes de Pokémon, seguridad y dependencias.

**Hallazgos en este proyecto:**
- `composer audit`: 9 avisos de seguridad nuevos de `twig/twig` (23 y 24 de noviembre, saltos del sandbox), corregidos en la 3.31.1. `npm audit` sin vulnerabilidades.
- `src/view/php/vitejs.php` volcaba `$aPage['aEnvironment']` (= `$_ENV`) con Kint.
- `app/Tool/Tool_ViteJS.php` seguía sin los 3 arreglos que se hicieron en `PHP_ViteJS` en la sesión 42 y sin la detección real de Vite: en `devel` se daba Vite por arrancado aunque no lo estuviera, y las páginas pedían su JavaScript al puerto de Vite y se quedaban sin scripts.
- `/vitejs/controller` daba 500: `ViteJS_Controller` usaba `$cViteJS` sin crearlo.
- Las imágenes de `/pokemon/*` (151) estaban rotas: la vista apuntaba a `/assets/img/NNN.png`, que no existe en los proyectos con Vite; las imágenes están en `src/image/static/pokemon` y ya entran en el manifest por el `import.meta.glob` de `app.js`.
- `vite.config.js`: 6 destinos de `vite-plugin-static-copy` con `rename: { stripBase: 1 }` dejaban la plantilla en `build/assets/{css,js,fonts…}`, pero las vistas la buscan en `build/assets/template/…`. En este proyecto ninguna vista usa la plantilla, así que no se notaba.
- No tenía contenedor de Docker ni bloque en ningún `Run_*.sh`.

**Cambios:**
- **Contenedor nuevo** `adpc_nginx_php_50` en `Docker_NGiNX_PHP_V1/Run/Run_Custom_01.sh` (`site.32.docker.com`, tipo `slim`): HTTP `8340`, HTTPS `4475`, Vite `8342`, siguiendo la numeración de 6 en 6. También en `Stop/Stop_Custom_01.sh`. El usuario aprobó los puertos; se ejecutó `Stop_Custom_01.sh` y `Run_Custom_01.sh` y arrancaron los 20 contenedores.
- **`.env` y `.env.dev`** (`.env.prod` sin tocar): `APP_URL=http://site-slim-vite-01.localhost`; `VITE_SERVER_ORIGIN_PORT` y `VITE_SERVER_HMR_CLIENT_PORT` = `8342` (antes `8288`, el de `Slim_Wipei_V1`) y `VITE_SERVER_HMR_HOST=site-slim-vite-01.localhost`; base de datos la del V2 (`192.168.1.253:6627`, `DB_SLM_TEST_V1`) con el usuario de prueba, sin copiar las credenciales del V2 (repositorio de GitHub), como en `PHP_ViteJS_V1`.
- **`Shell/Unix`:** `Init.Docker.sh`, `Init.Devel.sh`, `Init.Remote.sh`, `Init.Shell-Env.sh` y `shell.env.example` copiados del V2 (sin nombres de usuario ni contraseña), para que el contenedor instale `vendor` (y `node_modules`) al arrancar. Guía nueva `docs/AI/guides/ADPC_Shell_Env_Guide_{ES,EN}_V1.0.0.md`.
- **`app/Tool/Tool_ViteJS.php`:** la versión corregida de `PHP_ViteJS` (con `namespace App\Tool`): `mtdGetEntry()`, `mtdSetProperties()` y `mtdEntryExists()` corregidos, `mtdInlineJS()` con varias entradas, manifest sin aviso si no hay build, `mtdPortIsOpen()`. Nuevo `mtdFromEnvironment($aEnvironment)`: Vite solo cuenta como arrancado en `devel` y si su puerto (`VITE_SERVER_PORT`) responde dentro del contenedor; si no, se usa `public/build`. `mtdAssetURL()` sirve el archivo desde `src/` con Vite arrancado y, si no, el compilado (`mtdAssetBuildURL()` da siempre el compilado; `mtdAssetSource()` queda como alias). El manifest se lee una vez por objeto (las páginas piden más de 1 000 recursos).
- **1 construcciones** `new Tool_ViteJS(…, $aEnvironment['APP_ENV'] == 'devel')` en controladores y rutas → `Tool_ViteJS::mtdFromEnvironment($aEnvironment)`.
- **`ViteJS_Controller`:** crea `$cViteJS` con `mtdFromEnvironment()`; `/vitejs/controller` responde 200.
- **Kint:** `d($aPage['aEnvironment'], …)` de `vitejs.php` comentados con el motivo en inglés; `vitejs.php` sigue volcando las propiedades de `Tool_ViteJS` y el manifest.
- **Pokémon:** el controlador y la closure de `/pokemon/all/*` pasan `cViteJS` a la vista; `pokemons.php` y `pokemons.twig` usan `mtdAssetURL('image/static/pokemon/NNN.png')`.
- **`vite.config.js`:** quitados los 6 `rename: { stripBase: 1 }` (como en `Slim_Wipei_V1`): la plantilla vuelve a `build/assets/template/…`.
- **`public/build` recompilado** dentro del contenedor (`npm run build`, Vite 8.3.8): 157 archivos antiguos borrados y 159 nuevos (cambian los hash). Sin la contraseña (comprobado sin mostrarla).
- **`composer update`** dentro del contenedor, sin cambiar de versión mayor: `twig/twig` 3.30.0 → 3.31.1, `slim/slim` 4.15.3 → 4.16.0, `illuminate/*` 13.43.0 → 13.44.1, `guzzlehttp/psr7` 3.6.0, `nyholm/psr7` 1.8.3, `vlucas/phpdotenv` 5.8.1, `symfony/translation` y `symfony/clock` 8.2.0. `composer audit` sin avisos.
- **README:** secciones «Docker» y «Variables de los scripts `Shell`», arranque de Docker, contenedor, recursos y Vite, static-copy sin `stripBase`, fecha y enlace a esta bitácora.

**Comprobación** (en su contenedor; antes, en copias con contenedores temporales ya borrados):
- 23 rutas GET: 19 con 200, 4 con 500 (`/user/*` y `/pokemon/*`: el MariaDB local no tiene el usuario de prueba `testuser` del repositorio de GitHub; no es un fallo del código). Ruta inexistente 404, `POST /` 405 y HTTPS 200.
- Sin Vite: 0 referencias al puerto de Vite y ningún recurso local roto (incluidas las 151 imágenes de Pokémon y la plantilla). Con `npm run dev` (probado en Limitless y `Slim_ViteJS_V2`): cliente de Vite, entrada e imágenes de `src/` por el puerto publicado, todo 200; al pararlo, vuelve al build.
- `php -l` sin errores en `app` y `src`. La página principal y `vitejs` ya no contienen `DB_PASSWORD`.

**Queda:** cambiar la contraseña de la base de datos y del servidor (sigue en el historial de git), y hacer commit.

- No se hizo ningún commit.

### 2. Traefik

**Petición del usuario:** revisar los Slim que ya están en Traefik, preparar los que faltan respetando cómo están hechos, llevar la configuración también a Traefik V2 y probarlo todo.

**Cambios:** nuevo `traefik_site_slim_vite_01.yaml` (`site-slim-vite-01.localhost`, misma forma que `traefik_site_limitless_01.yaml`); ahora está en `Custom_01` y `Custom_02` de `Docker_Traefik_V1/Config` y de `Docker_Traefik_V2/Config`.

**Comprobación:** `http://site-slim-vite-01.localhost` y `https://…` por el Traefik arrancado: mismas respuestas en todas las rutas y recursos que por el puerto directo. La configuración de V2 se probó en un Traefik temporal (200 en HTTP y HTTPS, 404 en una ruta inexistente). El router TCP usa `tcp-ws`, como la plantilla, y Traefik lo desactiva porque ese entrypoint no existe (Pendientes 6.2); no afecta a HTTP.

- No se hizo ningún commit.

---

### Fin de Sesión: 2026-12-01
