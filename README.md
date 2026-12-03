# NewsCMS — Portal Informativo Universitario UNSM (Drupal 11)

Portal de noticias universitario del **Grupo 5** desarrollado sobre **Drupal 11.4**, con frontend fiel al tema oficial **Olivero** adaptado a NewsCMS, flujo editorial por roles, taxonomías, bloques modulares, 5 variaciones visuales y soporte dual para trabajar en equipo desde **Ubuntu WSL + DDEV (Docker)** y **Windows + XAMPP / Laragon**.

---

## 1. Requisitos por Entorno

| Entorno | Requisitos mínimos |
|---|---|
| **Opción A: Windows + XAMPP / Laragon** | **PHP >= 8.3** (extensiones `gd`, `pdo_mysql`, `zip`, `mbstring`, `openssl`, `xml`), **MariaDB >= 10.6** (o MySQL >= 8.0), **Composer** y **Git**. |
| **Opción B: Ubuntu WSL / Linux / Mac + DDEV (Docker)** | **Docker** + **DDEV** (PHP 8.4, MariaDB 11.8, phpMyAdmin y Mailpit se levantan automáticamente). |

> **Nota importante para XAMPP:** Drupal 11.4 exige **PHP >= 8.3** y **MariaDB >= 10.6**. Si tienes un XAMPP antiguo con PHP 8.2 / MariaDB 10.4, actualiza a una versión reciente de XAMPP/Laragon con PHP 8.3+ y MariaDB 10.6+, o usa Docker Desktop + DDEV.

---

## 2. Cómo levantarlo en Windows + XAMPP (Compañeros)

### Instalación rápida automática (recomendada)
1. Abre **XAMPP Control Panel** e inicia **Apache** y **MySQL**.
2. Clona el repositorio dentro de `C:\xampp\htdocs\`:
   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/MarioAbanto17/DrupalCMS.git
   cd DrupalCMS
   ```
3. Ejecuta el instalador automático:
   ```powershell
   scripts\setup-xampp.bat
   ```
   *(Verifica PHP >= 8.3 y Composer, instala dependencias con `composer install`, genera `web/sites/default/settings.php` y `settings.xampp.php` locales sin tocar Git, crea la base de datos `newscms_drupal`, importa `db/newscms_drupal.sql` y limpia la caché).*
4. Abre el sitio en tu navegador:
   - **Por subcarpeta:** `http://localhost/DrupalCMS/web/`
   - **Con dominio local limpio (opcional):** sigue los 3 pasos de [docs/xampp-vhost.conf](./docs/xampp-vhost.conf) para entrar por `http://newscms.local/`.

### Si prefieres importar la base de datos manualmente por phpMyAdmin
1. Entra a `http://localhost/phpmyadmin`.
2. Crea una base de datos llamada **`newscms_drupal`** con cotejamiento `utf8mb4_general_ci`.
3. Importa el archivo **`db/newscms_drupal.sql`**.
4. Asegúrate de tener `web/sites/default/settings.xampp.php` (copiado desde `settings.xampp.example.php`).

---

## 3. Cómo levantarlo en Ubuntu WSL / Linux con DDEV (Docker)

```bash
git clone https://github.com/MarioAbanto17/DrupalCMS.git
cd DrupalCMS
ddev start
ddev composer install
ddev import-db --file=db/newscms_drupal.sql.gz
ddev drush cr
```

### URLs disponibles en DDEV (`ddev status`):
- **Portal Público (Portada Editorial):** https://newscms.ddev.site/
- **Todas las Noticias (Buscador + Filtros):** https://newscms.ddev.site/noticias
- **Archivo Histórico (Año / Mes / Categoría):** https://newscms.ddev.site/archivo
- **Acceso Editorial (Login):** https://newscms.ddev.site/user/login
- **Panel de Contenido y Moderación:** https://newscms.ddev.site/admin/content/moderated
- **Configuración NewsCMS:** https://newscms.ddev.site/admin/config/newscms
- **phpMyAdmin:** https://newscms.ddev.site:8037 (`ddev phpmyadmin`)
- **Mailpit (correos locales):** https://newscms.ddev.site:8026 (`ddev mailpit`)

---

## 4. Usuarios y Roles Migrados

| Rol | Usuario | Correo | Contraseña | Permisos principales |
|---|---|---|---|---|
| **Administrador** | `admin` | `admin@newscms.test` | *(o acceso directo con `ddev drush uli` / `vendor\bin\drush uli`)* | Control total del sitio, módulos, temas y usuarios. |
| **Editor General** | `editor` | `editor@newscms.test` | `Editor2026!` | Revisar, aprobar/publicar, solicitar correcciones, archivar, gestionar categorías/etiquetas, comentarios y newsletter. |
| **Redactor Universitario** | `redactor` | `redactor@newscms.test` | `Redactor2026!` | Crear y editar noticias propias y enviarlas a revisión editorial (no puede publicar directamente). |

---

## 5. Reglas de Colaboración en Equipo (Git sin conflictos)

Para que el trabajo conjunto entre **WSL + DDEV** y **Windows + XAMPP** sea limpio:
1. **Nunca subas archivos de entorno local:** `settings.php`, `settings.ddev.php`, `settings.xampp.php`, `vendor/`, `web/core/` y `web/modules/contrib/` ya están ignorados en `.gitignore`.
2. **Antes de empezar a trabajar:**
   ```bash
   git pull origin main
   ```
   Si cambió `composer.lock`, ejecuta `composer install` (XAMPP) o `ddev composer install` (DDEV).
   Si cambió `db/newscms_drupal.sql`, vuelve a importarlo en tu BD local y limpia caché (`drush cr`).
3. **Dónde editar código del proyecto:**
   - Lógica, bloques, formularios y páginas: `web/modules/custom/newscms_core/`
   - Diseño, CSS y plantillas Twig: `web/themes/custom/newscms/`
   - Imágenes editoriales compartidas: `web/sites/default/files/newscms/`
4. **Trabajo con ramas:** crea una rama por tarea (`git checkout -b feat/mi-tarea`), haz commits atómicos y sube tu rama para integrarla a `main`.

---

## 6. Arquitectura del Proyecto en Drupal 11

- **Módulo personalizado:** `web/modules/custom/newscms_core`
  - **Rutas públicas:** Portada editorial (`/portada`), Catálogo buscable (`/noticias`), Archivo histórico (`/archivo`), Baja de Newsletter (`/newsletter/baja/{token}`).
  - **Bloques nativos de Drupal:** Ticker de Última Hora, Nube de Etiquetas, Feed de Redes Sociales, Gestor de Publicidad, Newsletter (+ RSS), Marcador Deportivo y Selector de Temas Visuales.
  - **Formularios de administración:** Configuración del portal, Redes sociales, Login social y Newsletter.
- **Tema personalizado (Subtema de Olivero):** `web/themes/custom/newscms`
  - Fiel al frontend oficial de Drupal 11 (**Olivero**) con menú principal nativo, buscador, breadcrumbs, comentarios y 5 estilos visuales (*Drupal Olivero NewsCMS*, *Newspaper*, *Digital Magazine*, *Tech Blog oscuro* y *Sports News*).
- **Respaldo de base de datos (`db/`):**
  - `db/newscms_drupal.sql` (para phpMyAdmin / Windows XAMPP) y `db/newscms_drupal.sql.gz` (para DDEV) con **12 noticias**, **5 categorías**, **14 etiquetas**, **Flujo Editorial**, **2 anuncios**, **4 redes sociales**, **1 comentario**, **1 suscriptor** y **1 boletín**.
