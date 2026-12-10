# Misión Yeny Yucra — Sitio web + Panel administrativo

Sitio web profesional con tienda virtual, cursos y panel administrativo para **Yeny Yucra**.
Desarrollado en **PHP 8 (vanilla, MVC ligero)** con **SQLite** y **Tailwind CSS**.

## Funcionalidades

### Sitio público
- **Inicio** con banner hero editable (título, descripción, imagen de fondo y 2 botones opcionales).
- Sección **“Mi misión, mi propósito”**.
- Banner **“Te invito un café”** con video vertical y botón que abre WhatsApp con mensaje prellenado.
- **Cuadros de beneficios**.
- **Tienda virtual** con productos (título, precio y descripción opcionales, galería de fotos).
- **Cursos y mentorías** (título, precio y descripción).
- **Footer** con contacto, redes sociales (TikTok, WhatsApp, Facebook, Instagram) y código QR.

### Panel administrativo (`/admin`)
- Login con usuario y contraseña.
- Dashboard con resumen.
- CRUD de **banners** (hero y café) con subida de imagen/video.
- CRUD de **productos** con subida múltiple de imágenes.
- CRUD de **cursos** con imagen.
- **Ajustes**: textos, contacto, WhatsApp, redes sociales, QR y cuadros de beneficios.

## Requisitos
- PHP 8.1+ con extensión `pdo_sqlite`.
- Node.js 18+ (solo para compilar Tailwind CSS).

## Instalación

1. **Dependencias de estilos** (solo la primera vez):
   ```bash
   npm install
   npm run build:css
   ```

2. **Configuración**: copia `.env.example` a `.env` y ajusta los valores.
   ```bash
   copy .env.example .env
   ```
   Variables importantes:
   - `ADMIN_USER` / `ADMIN_PASS`: credenciales del panel.
   - `APP_URL`: URL base (por defecto `http://localhost:8000`).
   - `DB_PATH`: déjalo vacío para usar `database/db.sqlite`.

3. **Base de datos** (crea el esquema y siembra contenido por defecto):
   ```bash
   php database/init.php
   ```
   Para reiniciar desde cero: `php database/init.php --fresh`

4. **Levantar el servidor**:
   ```bash
   php -S localhost:8000 -t public public/router.php
   ```
   O en Windows, ejecuta `serve.bat`.

5. Abre:
   - Sitio: <http://localhost:8000>
   - Panel: <http://localhost:8000/admin>

## Credenciales por defecto
- Usuario: `admin`
- Contraseña: `yeny2026`

> Cámbialas en el archivo `.env` antes de publicar.

## Estructura del proyecto
```
public/        Front controller, assets y archivos subidos
src/           Núcleo (Router, Database, Auth, Upload) y controladores
views/         Plantillas públicas y del panel
database/      Esquema, seed/init y archivo SQLite
config/        Configuración de la aplicación
storage/       Logs y temporales
```

## Notas
- Al editar estilos o clases de Tailwind en las vistas, recompila:
  ```bash
  npm run build:css
  ```
- Los archivos subidos se guardan en `public/assets/uploads/`.
- Las credenciales del admin se guardan en texto plano en `.env` (uso local). Para producción, considera moverlas a un hash seguro y proteger `.env`.
