# NewsCMS — Portal Informativo Universitario UNSM (Drupal 11)

Migración completa del proyecto **NewsCMS (Grupo 5)** a **Drupal 11.4 + DDEV**, con frontend fiel al tema oficial de Drupal 11 (**Olivero**) adaptado a nuestro CMS y entorno Docker unificado (`newscms`).

---

## 1. ¿Cómo levantarlo en cualquier máquina del equipo (DDEV)?

Solo necesitas **Docker** y **DDEV** instalados:

```bash
git clone https://github.com/MarioAbanto17/DrupalCMS.git
cd DrupalCMS
ddev start
ddev composer install
ddev import-db --file=db/newscms_drupal.sql.gz
ddev drush cr
```

### URLs disponibles (`ddev status`):
- **Portal Público (Portada Editorial):** https://newscms.ddev.site/
- **Todas las Noticias (Buscador + Filtros):** https://newscms.ddev.site/noticias
- **Archivo Histórico (Año / Mes / Categoría):** https://newscms.ddev.site/archivo
- **Acceso Editorial (Login):** https://newscms.ddev.site/user/login
- **Panel de Contenido y Moderación:** https://newscms.ddev.site/admin/content/moderated
- **Configuración de NewsCMS (Portal / Redes / Newsletter):** https://newscms.ddev.site/admin/config/newscms
- **phpMyAdmin (Base de datos visual):** https://newscms.ddev.site:8037 (o ejecuta `ddev phpmyadmin`)
- **Mailpit (Correos de Newsletter en local):** https://newscms.ddev.site:8026 (o ejecuta `ddev mailpit`)

---

## 2. Usuarios y Roles Migrados

| Rol | Usuario | Correo | Contraseña | Permisos principales |
|---|---|---|---|---|
| **Administrador** | `admin` | `admin@newscms.test` | *(o acceso directo con `ddev drush uli`)* | Control total del sitio, módulos, temas y usuarios. |
| **Editor General** | `editor` | `editor@newscms.test` | `Editor2026!` | Revisar, aprobar/publicar, solicitar correcciones, archivar, gestionar categorías/etiquetas, comentarios y newsletter. |
| **Redactor Universitario** | `redactor` | `redactor@newscms.test` | `Redactor2026!` | Crear y editar noticias propias y enviarlas a revisión editorial (no puede publicar directamente). |

---

## 3. Arquitectura Migrada a Drupal 11

- **Módulo personalizado:** `web/modules/custom/newscms_core`
  - **Controladores:** Portada editorial (`/portada`), Catálogo buscable (`/noticias`), Archivo histórico (`/archivo`), Baja de Newsletter (`/newsletter/baja/{token}`).
  - **6 Bloques nativos de Drupal:** Ticker de Última Hora, Nube de Etiquetas, Feed de Redes Sociales, Gestor de Publicidad, Newsletter y Selector de Temas Visuales.
  - **Formularios de administración:** Configuración del portal, Redes sociales y Gestión/envío de Newsletter.
- **Tema personalizado (Subtema de Olivero):** `web/themes/custom/newscms`
  - Fiel al frontend original de Drupal 11 (**Olivero**) con menú principal nativo, buscador, breadcrumbs, comentarios y 5 variaciones visuales (*Drupal Olivero NewsCMS*, *Newspaper*, *Digital Magazine*, *Tech Blog oscuro* y *Sports News*).
- **Contenido y base de datos (`db/newscms_drupal.sql.gz`):**
  - **12 noticias reales** (10 publicadas, 1 en *Pendiente de revisión*, 1 en *Cambios solicitados*) con sus **imágenes de portada**, **5 categorías**, **14 etiquetas**, **Flujo Editorial (`Flujo Editorial NewsCMS`)**, **2 banners publicitarios**, **4 redes sociales**, **1 comentario aprobado**, **1 suscriptor** y **1 boletín borrador**.
