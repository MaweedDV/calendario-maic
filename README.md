# Calendario Colaborativo de Promoción Territorial — MAIC Puerto Montt

Aplicación web **Laravel 11 + PHP 8.2** para reemplazar funcionalmente el registro compartido planteado originalmente en Microsoft Lists/Teams. **No hay integración automática con Microsoft 365**. El proyecto se distribuye como **código fuente**, y requiere instalar las dependencias de Laravel por Composer.

## Funciones incluidas

- Acceso con usuario y contraseña, con roles **administrador**, **coordinación OLN/MAIC** y **representante institucional**.
- Instituciones y gestión básica de cuentas por el administrador.
- Registrar, editar, filtrar y consultar actividades (fecha, sector, institución, temática y estado).
- Calendario mensual/semanal/lista con **FullCalendar CDN** (requiere conectividad del navegador); vista de listado sin CDN.
- Orígenes: **institucional, articulada, MAIC**. Para origen MAIC se exige referencia de acuerdo.
- Estados: propuesta, confirmada, realizada, reprogramada, suspendida.
- Colaboraciones interinstitucionales, tipo de aporte y compromisos con plazo/responsable.
- Advertencia de actividades coincidentes en el mismo sector y franja horaria.
- Historial de cambios y panel con indicadores.
- Horario configurado para **America/Santiago**. Datos personales de NNA y casos **no deben ingresarse**.

## Instalación desde el ZIP (Windows, Linux o cPanel compatible)

**Requisitos:** PHP 8.2+ (extensiones comunes Laravel: mbstring, openssl, PDO y driver MySQL, tokenizer, xml, ctype, fileinfo), Composer 2, MySQL/MariaDB, servidor web con `public/` como document root.

1. Descomprimir el ZIP en una carpeta.
2. Ejecutar `composer install --no-interaction` (en producción: `composer install --no-dev --optimize-autoloader`).
3. Copiar `.env.example` a `.env`. Crear base de datos `calendario_maic` y configurar `DB_*`.
4. Ejecutar `php artisan key:generate`.
5. Crear usuario inicial **antes** de ejecutar el seeder: definir `MAIC_ADMIN_EMAIL` y **`MAIC_ADMIN_PASSWORD`** en `.env` (contraseña aleatoria fuerte, mínimo 12 caracteres). Si no se configura, el seeder genera una contraseña aleatoria y la muestra **una sola vez en la consola**.
6. Ejecutar `php artisan migrate --seed`.
7. En desarrollo: `php artisan serve`, ingresar a `http://127.0.0.1:8000`.
8. En producción: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, HTTPS obligatorio, permisos de escritura en `storage/` y `bootstrap/cache/`. Ejecutar `php artisan config:cache` y `php artisan route:cache` tras verificar.

**Advertencia:** el ZIP no incorpora `vendor/`, pues no hay acceso a Composer y Packagist en el entorno de construcción. Es necesario instalar las dependencias en un equipo con acceso a Internet. Tampoco contiene datos institucionales reales.

## Roles y seguridad

| Perfil | Permisos |
|---|---|
| Administrador | Registrar instituciones y usuarios, administrar todas las actividades y acuerdos. |
| Coordinación | Gestionar actividades y compromisos de todas las instituciones, consultar indicadores. |
| Representante | Crear y editar actividades de su institución; proponer colaboración de su propia institución en actividades ajenas; consultar calendario común. |

Los formularios usan validación del servidor y protección CSRF. Las sesiones se regeneran al iniciar sesión y se invalidan al cerrar. Proteger siempre con HTTPS. Los contactos se deben limitar a datos de trabajo.

## Flujo sugerido para piloto

1. El administrador registra instituciones y titulares/suplentes.
2. Los representantes cargan los próximos tres meses de actividades, idealmente con 15 días de anticipación.
3. La coordinación revisa coincidencias, solicitudes de apoyo y estados antes de las sesiones MAIC.
4. Las instituciones se agregan como colaboradoras y se registran compromisos.
5. Al realizarse la actividad, se registra estado y breve aprendizaje.
6. Evaluar a los **60 días** la actualización del calendario, la cobertura por sector y el número de colaboraciones.

## Estructura

- `database/migrations`: instituciones, usuarios, actividades, colaboradores, compromisos y bitácora.
- `app/Models`: modelos Eloquent.
- `app/Http/Controllers`: autenticación, panel, actividades, colaboraciones, usuarios e instituciones.
- `resources/views`: interfaz Blade.
- `public/css/maic.css`: diseño institucional azul y turquesa.
- `routes/web.php`: rutas protegidas.

## Alcance / pendientes para producción

Este es un **MVP de implementación**, no un sistema municipal auditado ni desplegado. Se recomienda antes del uso real: pruebas funcionales con PHP 8.2 y MySQL, revisión de seguridad, respaldo automático, política de retención, registro de consentimientos de cuentas institucionales, recuperación de contraseñas por correo, exportación Excel/PDF, notificaciones, tests automatizados y evaluación de accesibilidad. El campo de actualización del panel es una aproximación, no un cálculo auditado del indicador de vigencia. La integración Microsoft 365 no está implementada. Prohibido registrar antecedentes o datos sensibles de NNA o familias.


## Identidad institucional — versión actualizada

Se incorporaron los logotipos originales entregados para DIDECO (blanco, color y negro) y OLN (símbolo y versión Puerto Montt) en `public/images/institucional/`.

- Acceso (`resources/views/auth/login.blade.php`): DIDECO a color y OLN Puerto Montt.
- Menú lateral (`resources/views/layouts/app.blade.php`): DIDECO blanco sobre fondo azul oscuro y OLN sobre placa blanca.
- Panel (`resources/views/dashboard.blade.php`): franja institucional con ambos logotipos.
- Estilos: `public/css/maic.css` (incluye diseño responsive).

Se usan rutas `asset()` y no se modifica la base de datos ni los controladores. Para ver los cambios tras actualizar archivos en un despliegue existente, usa `php artisan view:clear` y limpia la caché del navegador.


## Idioma del sistema (español de Chile)

La interfaz para los usuarios está en español: acceso, navegación, estados, roles, formularios, errores, validaciones, paginación y calendario. Los nombres internos de programación, rutas, archivos y variables permanecen en inglés porque Laravel los utiliza técnicamente; **no se presentan como etiquetas visibles**.

Las traducciones están en `lang/es`. El idioma se configura con `APP_LOCALE=es` y `APP_FALLBACK_LOCALE=es` en `.env`. El calendario utiliza la traducción española de FullCalendar mediante `locales-all.global.min.js`. Para visualizarlo se requiere acceso a los archivos del proveedor CDN; si deseas uso sin internet, aloja ambas bibliotecas de FullCalendar en `public/` (revisar sus licencias).

Si actualizas una instalación ya existente, reemplaza el código de la aplicación y ejecuta `php artisan optimize:clear` para refrescar las vistas y las traducciones. No reemplaces el `.env` de producción ni borres la base de datos.
