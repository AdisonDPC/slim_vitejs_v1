# ADPC Bitácora Conversacional — Slim_ViteJS_V1
**Versión:** V1.2.0  
**Fecha:** 2026-11-30  
**Idioma:** Español  
**Proyecto:** Slim_ViteJS_V1  
**Autor:** Adison Daniel Pérez Caraballo  
**Continúa:** V1.1.0

---

## Sesión V1.2.0 — 2026-11-30

Sesión multiproyecto iniciada desde el workspace de VS Code de `I_Offertator_V1` (sesión 43 del historial de Docker).

### 1. Nomenclatura: `func` / `proc` / `mtd`

**Petición del usuario:** las funciones se llaman `funcNombre`, los procedimientos `procNombre` y los métodos `mtdNombre` (nunca `fn`); revisar lo hecho y renombrar `Init.ShellEnv.sh` a `Init.Shell-Env.sh`.

**Cambios en este proyecto:**
- **`vite.config.js`:** `fnExistingTargets` → `funcExistingTargets` (función suelta: prefijo `func`, nunca `fn`). README actualizado.
- **`app/Exception/Handler/HTML_Error_Handler.php`:** el método privado `getTemplate` (añadido en una sesión anterior) → `mtdGetTemplate`. Los métodos que ya tenía la clase (`getExceptionDetail`, `getHandler`) no se han tocado.

**Comprobación:** `node --check` y carga del `vite.config.js` correctos; `php -l` sin errores.

### 2. Revisión de seguridad antes del commit en GitHub

**Petición del usuario:** comprobar que el commit de `slim_vitejs_v1` es seguro (sin usuario ni contraseña del Shell, `.env` con la contraseña de prueba) y arreglar `slim_vitejs_v1`.

**Cambios en este proyecto:**
- `public/build/assets/js/entry-app-1-7726ef37.js` (en GitHub desde el primer commit, 11/12/2025) tenía el usuario y la contraseña **reales** del servidor en dos `console.log`: quitadas solo esas dos sentencias (`node --check` correcto; el resto del bundle igual). No se recompila porque `package.json` pide Vite 8 y `node_modules`/`package-lock.json` siguen en Vite 4.4.9 (proyecto sin contenedor).
- `src/js/app.js`: `console.log(__DB_USERNAME__)` y `console.log(__DB_PASSWORD__)` comentados, con el aviso de no registrar credenciales (como en `PHP_ViteJS_V1`).
- Revisado lo que se sube: ningún nombre de usuario ni la contraseña; los `.env` usan `testuser` con la contraseña de prueba y no cambian.

**Para el usuario (urgente):** cambiar esa contraseña en el servidor y en la base de datos (está publicada) y actualizarla con `bash Shell/Unix/Init.Shell-Env.sh --password`. Pendiente 5.7 de `Docker/AI`.

- No se hizo ningún commit.

---

### Fin de Sesión: 2026-11-30
