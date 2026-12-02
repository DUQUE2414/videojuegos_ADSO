# Gestor Videojuegos (ADSO)

Sistema web desarrollado con **Laravel 12 y PHP 8.2** para la gestión de un catálogo e inventario de videojuegos y control de usuarios con roles, evolucionado a partir del proyecto base del programa de formación **Análisis y Desarrollo de Software (ADSO)**.

Este documento reúne el entorno verificado en Linux (CachyOS) con Fish Shell, la configuración de la base de datos `gestor_videojuegos` en MariaDB/MySQL (XAMPP), las funcionalidades implementadas para videojuegos y usuarios, las correcciones realizadas y las pautas de despliegue en la nube.

## 1. Información general del proyecto

* **Nombre:** Gestor Videojuegos
* **Contexto académico:** Programa de formación Análisis y Desarrollo de Software (ADSO)
* **Tipo de aplicación:** Aplicación web CRUD con autenticación y control de acceso por roles
* **Framework:** Laravel (`12.69.3`)
* **Lenguaje de programación:** PHP (`8.2.12`)
* **Estilos / Frontend:** Tailwind CSS y plantillas Blade
* **Base de datos:** MariaDB / MySQL (`10.4.32-MariaDB` vía XAMPP) — base de datos `gestor_videojuegos`
* **Entorno de desarrollo:** Visual Studio Code y XAMPP
* **Sistema operativo:** Linux (CachyOS)
* **Shell:**  Fish Shell
* **Control de versiones:**  Git

### Propósito y alcance

**Gestor Videojuegos** permite administrar un inventario de videojuegos (`nombre`, `plataforma`, `stock`, `lanzamiento`, `precio`) y gestionar las cuentas de usuario (`name`, `email`, `password`, `role` ) con distintos niveles de acceso (`admin`, `vendedor`, `cliente`), incorporando interfaces adaptadas al dominio de videojuegos

## 2. Herramientas y versiones verificadas

Las siguientes versiones fueron verificadas en el equipo de desarrollo:

| Herramienta | Versión verificada | Comando de verificación |
| :--- | :--- | :--- |
| PHP | `8.2.12` (CLI) (`/opt/lampp/bin/php`) | `php -v` |
| Composer | `2.10.3` (`~/.local/bin/composer`) | `composer -V` |
| Laravel Framework | `12.69.3` | `php artisan --version` |
| Git | `2.56.0` | `git --version` |
| Visual Studio Code | Editor de código | `code --version` |
| XAMPP / MariaDB | `10.4.32-MariaDB` | `xstatus` / `mysql` |

## 3. Entidades, roles y módulos implementados

### Entidad `Videojuego`
* **Campos principales:** `nombre`, `plataforma`, `stock`, `lanzamiento`, `precio`.
* **Operaciones:** listado con filtros por nombre y plataforma (`index`), creación (`create` / `store`), edición (`edit` / `update`) y eliminación (`destroy`), respetando las políticas de autorización (`@can`) según el rol del usuario.
* **Vistas:** `resources/views/videojuegos/index.blade.php`, `create.blade.php`, `edit.blade.php` y `_form.blade.php`.

### Entidad `User` y roles
* **Campos principales:** `name`, `email`, `password`, `role`.
* **Roles del sistema:** `admin`, `vendedor` y `cliente`.
* **Operaciones administrativas:** listado con búsqueda (`q`) y filtro por rol (`role`), creación de usuarios, edición de datos/rol/contraseña opcional y eliminación (impidiendo autoeliminación del usuario activo).
* **Vistas administrativas:** `resources/views/admin/users/index.blade.php`, `create.blade.php` y `edit.blade.php`.

### Interfaz y layout
* **Layout principal (`resources/views/layouts/app.blade.php`):** navegación superior adaptada al tema oscuro (`bg-slate-950` / `bg-slate-900`), enlaces según sesión y rol (`admin`), mensajes de estado y soporte para vistas extendidas.
* **Ajustes aplicados:** diseño oscuro temático de videojuegos, insignias visuales por rol y nivel de stock, respaldo seguro de `$roles` en las vistas de usuarios, corrección de cierres Blade (`@endforeach`) y ajuste de espaciado/padding en controles `<select>` para evitar que la flecha se superponga al texto.

## 4. Configuración del entorno local

### Paso 1. Ubicarse en el proyecto y abrir VS Code
Desde la terminal Fish:

```fish
cd ~/Documentos/gestor-adso
code .
```

### Paso 2. Configurar `.env`
Si aún no existe el archivo `.env`, generarlo a partir de `.env.example` y crear la clave de aplicación:

```fish
cp .env.example .env
php artisan key:generate
```

Configurar los parámetros generales y de base de datos en `.env` (sin colocar credenciales sensibles en el repositorio):

```env
APP_NAME="Gestor Videojuegos"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestor_videojuegos
DB_USERNAME=root
DB_PASSWORD=
```

### Paso 3. Crear la base de datos en MariaDB / XAMPP
Con el servicio de base de datos de XAMPP activo, conectarse y crear `gestor_videojuegos`:

```fish
mysql -h 127.0.0.1 -P 3306 -u root
```

```sql
CREATE DATABASE IF NOT EXISTS gestor_videojuegos
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Paso 4. Migrar, sembrar y limpiar cachés
Ejecutar las migraciones y seeders configurados para poblar datos iniciales y usuarios de prueba:

```fish
php artisan migrate:fresh --seed
php artisan optimize:clear
```

*(Nota: Los datos de acceso dependen de lo definido en tus seeders locales o variables de entorno; no se documentan contraseñas en este archivo).*

## 5. Ejecución en desarrollo

Con los servicios de base de datos activos, iniciar el servidor de Laravel (y Vite si compiles assets en desarrollo):

```fish
php artisan serve
```

Acceder en el navegador a `http://127.0.0.1:8000`. Para detener el servidor en la terminal, usar `Ctrl + C`.

## 6. Consideraciones para despliegue en la nube

* **Base de datos:** crear una instancia MySQL/MariaDB gestionada en la nube y configurar `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en las variables de entorno del proveedor.
* **Sesiones, caché y colas:** mantener `SESSION_DRIVER=database`, `CACHE_STORE=database` y `QUEUE_CONNECTION=database` (o servicios externos persistentes) cuando el entorno de ejecución tenga sistema de archivos efímero.
* **Plataformas:** los servicios orientados a sitios estáticos o funciones serverless sin runtime PHP persistente no son equivalentes a un servidor PHP/MySQL tradicional; se recomienda un entorno con soporte PHP 8.2, compilación de assets (`npm run build`), `public/` como raíz web y ejecución de `php artisan migrate --force` y `php artisan config:cache`.

## 7. Solución de problemas frecuentes

* **Error `Undefined variable $roles` en vistas de usuarios:** verificar que el controlador pase `$roles` y que las vistas incluyan el respaldo `@php($roles = $roles ?? ['admin', 'vendedor', 'cliente'])`, limpiando vistas con `php artisan view:clear`.
* **Error de sintaxis en Blade (`endforeach`):** revisar que cada `@foreach` tenga su cierre correspondiente y ejecutar `php artisan view:clear`.
* **Flecha del `<select>` encima del texto:** usar padding derecho suficiente (`pr-8` o `pr-9`) y ancho mínimo adecuado en el selector.
* **Tablas no visibles en el panel de base de datos:** confirmar con `php artisan tinker` a qué base está conectado Laravel (`DB::connection()->getDatabaseName()`) y refrescar el explorador de esquemas/tablas.

## 8. Estructura general del proyecto

```text
gestor-adso/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
│       ├── admin/users/
│       ├── layouts/
│       └── videojuegos/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 9. Información del proyecto y autor

* **Proyecto:** Gestor Videojuegos
* **Programa de formación:** Análisis y Desarrollo de Software (ADSO)
* **Usuario del equipo:** `duque`
* **Ruta local del proyecto:** `~/Documentos/gestor-adso`
* **Entorno de desarrollo:** Linux (CachyOS), Fish Shell, Visual Studio Code y XAMPP