# DRIC · UMSS
## Manual técnico de instalación, publicación y operación

### Dirección de Relaciones Internacionales y Convenios
Universidad Mayor de San Simón · Cochabamba, Bolivia

Documento dirigido al personal de DTIC responsable de infraestructura, despliegue, respaldo y mantenimiento del portal institucional.

| Control documental | Información |
|---|---|
| Fecha de revisión | 11 de diciembre de 2026 |
| Aplicación pública | Next.js y React |
| Administración y API | Laravel |
| Base de datos | PostgreSQL |
| Idiomas públicos | Español e inglés |
| Idioma administrativo | Español |
| Entorno de publicación | Servidores institucionales con HTTPS |
| Alcance | Código local revisado; configuración de producción por completar y validar |

> La publicación comprende dos aplicaciones y un almacenamiento persistente. Copiar únicamente el código o restaurar únicamente PostgreSQL no recupera el servicio completo.

---

## Índice de capítulos

1. [Arquitectura y alcance](#1-arquitectura-y-alcance)
2. [Versiones y requisitos](#2-versiones-y-requisitos)
3. [Preparación de la entrega](#3-preparación-de-la-entrega)
4. [Servidor y base de datos](#4-servidor-y-base-de-datos)
5. [Configuración del backend](#5-configuración-del-backend)
6. [Datos iniciales y primera cuenta](#6-datos-iniciales-y-primera-cuenta)
7. [Configuración del frontend](#7-configuración-del-frontend)
8. [Publicación con Nginx y servicios](#8-publicación-con-nginx-y-servicios)
9. [Correo, archivos y conectividad](#9-correo-archivos-y-conectividad)
10. [Pruebas de aceptación](#10-pruebas-de-aceptación)
11. [Traslado, actualizaciones y recuperación](#11-traslado-actualizaciones-y-recuperación)
12. [Operación y diagnóstico](#12-operación-y-diagnóstico)
13. [Entrega formal a DTIC](#13-entrega-formal-a-dtic)

---

## 1. Arquitectura y alcance

### 1.1. Componentes del sistema

```mermaid
flowchart TD
    V["Visitantes"] --> HTTPS["Nginx · HTTPS"]
    E["Personal autorizado"] --> HTTPS
    HTTPS --> WEB["Next.js · Sitio público"]
    HTTPS --> PHP["PHP-FPM · Laravel"]
    WEB --> API["API pública Laravel"]
    API --> DB[("PostgreSQL")]
    PHP --> DB
    PHP --> FILES["Archivos persistentes"]
    API --> SMTP["Servidor SMTP"]
    PHP --> SMTP
```

| Componente | Función |
|---|---|
| Next.js | Presenta el sitio público bilingüe y consulta el contenido institucional. |
| Laravel | Sirve el panel administrativo, aplica permisos y atiende la API. |
| PostgreSQL | Conserva usuarios, permisos, contenidos, traducciones, certificados y configuración. |
| Almacenamiento persistente | Conserva imágenes, documentos y fotografías cargados desde el panel. |
| SMTP | Entrega solicitudes de atención y enlaces de recuperación de contraseña. |
| Nginx | Publica los dominios mediante HTTPS y dirige las solicitudes al servicio correspondiente. |

### 1.2. Aplicaciones y dominios

Se propone utilizar dos nombres institucionales:

| Servicio | Dirección ilustrativa |
|---|---|
| Sitio público | `https://dric.ejemplo.edu.bo` |
| Administración y API | `https://dric-admin.ejemplo.edu.bo` |

Estos dominios son ejemplos y deben sustituirse por los nombres aprobados por DTIC.

El sitio público utiliza rutas como:

```text
/es/inicio
/en/inicio
/es/contacto
/es/agendar-cita
/es/validar-certificado
```

El backend publica:

```text
/admin/login
/admin
/api/site-settings
/api/pages/{slug}
/api/certificates/verify
/api/appointments
/up
```

### 1.3. Estructura del repositorio

```text
Repositorio
├── README.md
└── DRIC
    ├── frontend
    │   ├── app
    │   ├── components
    │   ├── lib
    │   ├── messages
    │   ├── public
    │   ├── package.json
    │   └── package-lock.json
    ├── backend
    │   ├── app
    │   ├── bootstrap
    │   ├── config
    │   ├── database
    │   ├── public
    │   ├── resources
    │   ├── routes
    │   ├── storage
    │   ├── composer.json
    │   └── composer.lock
    └── docs
```

Debe conservarse la relación entre `backend` y `frontend`. Algunas funciones administrativas buscan recursos incorporados dentro de `../frontend/public`.

### 1.4. Persistencia

| Elemento | Ubicación |
|---|---|
| Datos institucionales | PostgreSQL |
| Archivos públicos cargados | `DRIC/backend/storage/app/public` |
| Archivos privados de la aplicación | `DRIC/backend/storage/app/private` |
| Recursos incorporados al frontend | `DRIC/frontend/public` |
| Recursos incorporados al backend | `DRIC/backend/public/images` |
| Configuración privada | Variables de entorno o `.env` protegido |
| Registros de Laravel | `DRIC/backend/storage/logs` |

Los archivos ignorados por Git no forman parte de una entrega mediante clonación. Los medios cargados y las credenciales requieren un traslado independiente.

[Volver al índice](#índice-de-capítulos)

---

## 2. Versiones y requisitos

### 2.1. Plataforma

| Componente | Requisito o versión observada |
|---|---|
| PHP | El proyecto exige `^8.4`: PHP 8.4 o superior dentro de la rama 8.x, sujeto a compatibilidad. |
| PHP local observado | 8.4.6 |
| Composer | Composer 2; versión local observada: 2.8.8 |
| Node.js | Next.js instalado exige Node.js `>=20.9.0`. |
| Node.js local observado | 22.20.0 |
| npm local observado | 10.9.3 |
| PostgreSQL | Motor previsto para la publicación institucional. |
| Cliente PostgreSQL local observado | 17.4; este dato no identifica la versión del servidor. |
| Servidor web | Nginx con PHP-FPM, o una infraestructura equivalente adaptada por DTIC. |

Para producción deben utilizarse revisiones con mantenimiento de seguridad vigente. Las versiones locales anteriores documentan el entorno observado; no constituyen una recomendación de mantener indefinidamente esos parches.

El requisito mínimo de Node.js coincide con la documentación de [instalación de Next.js](https://nextjs.org/docs/app/getting-started/installation).

### 2.2. Dependencias PHP fijadas

| Dependencia | Versión en `composer.lock` |
|---|---|
| Laravel Framework | 12.53.0 |
| Spatie Laravel Permission | 7.2.3 |
| Laravel Tinker | 2.11.1 |
| PHPUnit, para desarrollo y pruebas | 11.5.55 |

Aunque Laravel 12 admite versiones anteriores de PHP, este proyecto y la versión instalada de Spatie requieren PHP 8.4.

### 2.3. Dependencias del frontend fijadas

| Dependencia | Versión |
|---|---|
| Next.js | 16.1.7 |
| React | 19.2.3 |
| React DOM | 19.2.3 |
| next-intl | 4.12.0 |
| Material UI | 9.0.1 |
| Material UI Icons | 9.0.1 |
| Material UI Next.js | 9.0.1 |
| Emotion Cache | 11.14.0 |
| Emotion React | 11.14.0 |
| Emotion Styled | 11.14.1 |
| Framer Motion | 12.38.0 |
| Lucide React | 0.577.0 |
| clsx | 2.1.1 |
| tailwind-merge | 3.5.0 |
| Tailwind CSS | 4.2.1 |
| Tailwind PostCSS | 4.2.1 |
| TypeScript | 5.9.3 |
| ESLint | 9.39.4 |
| ESLint Config Next | 16.1.7 |
| Tipos de Node.js | 20.19.37 |
| Tipos de React | 19.2.14 |
| Tipos de React DOM | 19.2.3 |

Las versiones con `^` en `package.json` representan rangos permitidos. `package-lock.json` registra las versiones exactas que instala `npm ci`.

### 2.4. Extensiones de PHP

Verificar, como mínimo:

```text
ctype
curl
dom
fileinfo
filter
hash
mbstring
openssl
pcre
PDO
pdo_pgsql
session
tokenizer
xml
```

Se recomienda habilitar OPcache para PHP-FPM. Las herramientas de pruebas pueden necesitar extensiones adicionales, como `xmlwriter` y `pdo_sqlite`.

La comprobación definitiva de compatibilidad debe realizarse con:

```bash
composer check-platform-reqs --no-dev
```

### 2.5. Recursos de infraestructura

El dimensionamiento debe basarse en pruebas de carga y en la cantidad de archivos.

Como punto de partida para un entorno pequeño puede evaluarse una máquina con 2 vCPU y 4 GB de RAM, con capacidad adicional o un entorno separado para compilar Next.js. Esta referencia no representa una medición de capacidad del proyecto.

Se necesita almacenamiento para:

- Base de datos.
- Medios cargados.
- Código y dependencias.
- Compilaciones.
- Registros.
- Respaldos y retención.

[Volver al índice](#índice-de-capítulos)

---

## 3. Preparación de la entrega

### 3.1. Pendientes detectados

La revisión encontró dos aspectos que deben resolverse y comprobarse antes de aprobar una entrega de producción:

| Pendiente | Evidencia | Tratamiento |
|---|---|---|
| Desincronización de Composer | `composer validate --no-check-publish` informa que el archivo de bloqueo no está actualizado. | Sincronizar y revisar `composer.json` y `composer.lock` en una rama de preparación. |
| Autoload de validadores de páginas | `App\Http\Requests\StorePageRequest` y `App\Http\Requests\UpdatePageRequest` no se resuelven; los archivos están en `app/Http/Requests/Admin`. | Corregir la correspondencia entre ubicación, namespace e importaciones; probar creación y edición de páginas. |

Estos problemas no se corrigen con variables de entorno ni con la instalación del servidor.

No debe ejecutarse un `composer update` general sobre el servidor de producción para resolverlos. La entrega debe llegar con archivos de dependencias coherentes y probados.

Composer utiliza el archivo de bloqueo para reproducir las versiones de una instalación. Véase [instalación de dependencias con Composer](https://getcomposer.org/doc/01-basic-usage.md).

### 3.2. Identificar la versión entregada

Registrar el commit aprobado:

```bash
git rev-parse HEAD
git status --short
```

La instalación institucional debe partir de un commit revisado, sin cambios locales pendientes que alteren el comportamiento publicado.

### 3.3. Obtener el código

Ejemplo de ubicación:

```bash
git clone https://github.com/Fer-Pizar/DRIC.git /srv/dric/repo
cd /srv/dric/repo
```

En los capítulos siguientes se utilizarán:

```text
/srv/dric/repo/DRIC/backend
/srv/dric/repo/DRIC/frontend
```

Las rutas, usuarios del sistema y nombres de servicios deben adaptarse al servidor real.

### 3.4. Diferenciar instalación y traslado

| Situación | Procedimiento |
|---|---|
| Instalación completamente nueva | Crear una base vacía, ejecutar migraciones y cargar los datos iniciales aprobados. |
| Traslado desde Railway u otro servidor | Restaurar la base existente y copiar los archivos persistentes. |
| Actualización de una instalación | Respaldar, instalar la versión aprobada y aplicar únicamente las migraciones pendientes. |

> Sobre una base con contenido institucional no deben ejecutarse `migrate:fresh`, `migrate:refresh` ni una carga completa de sembradores sin una revisión específica.

[Volver al índice](#índice-de-capítulos)

---

## 4. Servidor y base de datos

### 4.1. Preparar los servicios

DTIC debe instalar y mantener:

- Nginx.
- PHP 8.4 con PHP-FPM y extensiones.
- Composer 2.
- Node.js y npm compatibles.
- PostgreSQL o acceso a un servicio PostgreSQL institucional.
- Git.
- Certificados TLS.
- Herramientas de respaldo y supervisión.

Los nombres de paquetes y repositorios dependen de la distribución Linux. PHP 8.4 puede requerir una fuente de paquetes aprobada por DTIC.

### 4.2. Verificar herramientas

```bash
php -v
php -m
composer --version
node --version
npm --version
psql --version
```

PHP de consola y PHP-FPM deben utilizar una versión y extensiones compatibles. Una instalación correcta en consola no garantiza que PHP-FPM tenga el mismo entorno.

### 4.3. Crear una base nueva

Este procedimiento corresponde únicamente a una instalación nueva.

Desde una sesión administrativa de PostgreSQL:

```sql
CREATE ROLE dric_app LOGIN;
\password dric_app
CREATE DATABASE dric OWNER dric_app ENCODING 'UTF8';
```

La contraseña se introduce mediante el diálogo de PostgreSQL y se conserva en el gestor institucional de secretos.

La cuenta de aplicación no debe ser superusuario. Debe disponer de los permisos necesarios sobre su base y esquema. Si DTIC separa la cuenta de migraciones de la cuenta de ejecución, debe asignar y documentar los permisos correspondientes.

### 4.4. Red y cifrado

- PostgreSQL debe aceptar conexiones únicamente desde los servidores autorizados.
- La base no debe exponerse indiscriminadamente a Internet.
- Las conexiones remotas deben utilizar el cifrado y la verificación de certificados definidos por DTIC.
- En producción, `DB_SSLMODE` debe corresponder a esa política.
- Para `verify-full`, deben estar disponibles la cadena de confianza y un nombre de servidor válido.

### 4.5. Inventario de tablas

La cantidad de tablas debe obtenerse del entorno instalado. La base local revisada anteriormente tenía 24 tablas; una instalación nueva puede incluir además tablas de infraestructura para caché y colas previstas por las migraciones.

No debe eliminarse una tabla únicamente porque no tenga líneas de relación en un ERD. Sesiones, recuperación de contraseñas, caché, migraciones y colas cumplen funciones técnicas.

[Volver al índice](#índice-de-capítulos)

---

## 5. Configuración del backend

### 5.1. Archivo de entorno

Desde el backend:

```bash
cd /srv/dric/repo/DRIC/backend
cp .env.example .env
```

El ejemplo incluido contiene valores de desarrollo y SQLite. Debe adaptarse antes de ejecutar migraciones.

Configuración orientativa:

```dotenv
APP_NAME="DRIC UMSS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://dric-admin.ejemplo.edu.bo
FRONTEND_URL=https://dric.ejemplo.edu.bo

APP_LOCALE=es
APP_FALLBACK_LOCALE=es

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=servidor-postgresql.interno
DB_PORT=5432
DB_DATABASE=dric
DB_USERNAME=dric_app
DB_PASSWORD="SUSTITUIR_POR_SECRETO"
DB_SSLMODE=verify-full

SESSION_DRIVER=database
SESSION_LIFETIME=120
ADMIN_IDLE_TIMEOUT_MINUTES=60
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.ejemplo.edu.bo
MAIL_PORT=587
MAIL_USERNAME=cuenta-autorizada@ejemplo.edu.bo
MAIL_PASSWORD="SUSTITUIR_POR_SECRETO"
MAIL_FROM_ADDRESS=cuenta-autorizada@ejemplo.edu.bo
MAIL_FROM_NAME="DRIC UMSS"

DRIC_APPOINTMENT_RECIPIENT_EMAIL=oficina-dric@ejemplo.edu.bo
DRIC_APPOINTMENT_RECIPIENT_NAME="DRIC UMSS"
```

Los dominios y secretos anteriores son ilustrativos.

Se propone caché en archivos y ejecución síncrona para una primera instalación en un único servidor. Si se utilizan varias instancias, la caché, las sesiones, los archivos y los límites de intentos deben coordinarse mediante servicios compartidos.

### 5.2. Instalar dependencias

Una vez corregida la desincronización de Composer:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
```

No utilizar `--ignore-platform-reqs` para ocultar incompatibilidades.

### 5.3. Clave de aplicación

Para una instalación nueva:

```bash
php artisan key:generate
```

Para una instalación trasladada, conservar la `APP_KEY` existente mediante un canal seguro.

La clave debe permanecer estable entre reinicios y publicaciones. Regenerarla arbitrariamente puede invalidar sesiones y afectar datos cifrados.

### 5.4. Permisos de escritura

PHP necesita escritura en:

```text
storage/
bootstrap/cache/
```

El código restante debe ser administrado por la cuenta de despliegue, con lectura para los servicios que lo necesiten.

En una instalación donde PHP-FPM utiliza `www-data`, un ejemplo para los directorios de ejecución es:

```bash
sudo chown -R dric:www-data storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod 2770 {} \;
sudo find storage bootstrap/cache -type f -exec chmod 660 {} \;
```

La pertenencia a grupos y el acceso de Nginx a los archivos públicos deben verificarse con los usuarios reales del servidor.

No aplicar permisos `777`.

### 5.5. Almacenamiento público

```bash
php artisan storage:link
```

Debe existir esta relación:

```text
public/storage → storage/app/public
```

Un enlace copiado desde otra máquina puede conservar una ruta absoluta inválida. Debe comprobarse y recrearse de forma controlada en el servidor de destino.

### 5.6. Migraciones

Para una base nueva o una restauración ya completada:

```bash
php artisan migrate:status
php artisan migrate --force
```

El primer comando permite revisar el estado. El segundo modifica la estructura y debe ejecutarse con respaldo y sobre la base correcta.

### 5.7. Optimización

Después de configurar el entorno y preparar los datos:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Si cualquiera de estos comandos falla, resolver la causa antes de continuar.

Los permisos de `storage` y `bootstrap/cache`, la raíz web `public/` y la desactivación de depuración forman parte de las condiciones de [despliegue de Laravel](https://laravel.com/docs/12.x/deployment).

### 5.8. Zona horaria y fechas

El código revisado mantiene:

```text
config/app.php → timezone = UTC
```

No existe una lectura de `APP_TIMEZONE` en esa configuración. Añadir esa variable al `.env` no cambia por sí solo la zona horaria de Laravel.

La fecha de emisión del certificado es un campo `date`: la API entrega `YYYY-MM-DD` y la pantalla lo presenta como `DD/MM/YYYY`, sin convertirlo mediante una hora UTC.

Cualquier cambio general de zona horaria debe realizarse como modificación del código, con pruebas de fechas, sesiones y publicaciones programadas.

[Volver al índice](#índice-de-capítulos)

---

## 6. Datos iniciales y primera cuenta

### 6.1. Instalación nueva

Revisar previamente los contenidos incorporados y ejecutar:

```bash
php artisan db:seed --force
```

La carga prepara idiomas, roles y contenidos institucionales.

Los sembradores pueden incorporar o actualizar registros. No deben utilizarse como un paso automático de cada despliegue sobre una base editorial existente.

### 6.2. Instalación trasladada

Restaurar la base de origen y sus archivos. Después:

```bash
php artisan migrate --force
```

No volver a cargar todos los contenidos iniciales.

### 6.3. Crear el primer administrador

No hay un registro público destinado a crear administradores.

Desde el servidor, una persona autorizada puede abrir:

```bash
php artisan tinker
```

Dentro de Tinker:

```php
$email = 'responsable@ejemplo.edu.bo';

if (\App\Models\User::where('email', $email)->exists()) {
    throw new \RuntimeException('La cuenta ya existe. Debe revisarse antes de continuar.');
}

$password = \Laravel\Prompts\password(
    label: 'Contraseña inicial, mínimo 12 caracteres',
    required: true
);

if (mb_strlen($password) < 12) {
    throw new \RuntimeException('La contraseña debe tener al menos 12 caracteres.');
}

$user = \App\Models\User::create([
    'name' => 'Responsable DTIC',
    'email' => $email,
    'password' => \Illuminate\Support\Facades\Hash::make($password),
]);

$user->assignRole('Admin');

unset($password);
```

El rol `Admin` debe existir previamente por la carga inicial o por la ejecución revisada del sembrador de roles.

La contraseña se introduce de forma oculta. Debe entregarse por el procedimiento institucional y cambiarse conforme a la política de cuentas.

### 6.4. Asignación a una cuenta existente

El sembrador `RolePermissionSeeder` puede asignar `Admin` a una cuenta existente cuando `DRIC_ADMIN_EMAIL` contiene su correo.

No crea esa cuenta.

Si se utiliza este mecanismo:

1. Revisar la cuenta destinataria.
2. Configurar temporalmente `DRIC_ADMIN_EMAIL`.
3. Actualizar la configuración cargada por Laravel.
4. Ejecutar el sembrador de roles.
5. Retirar la variable temporal y regenerar la caché de configuración.
6. Confirmar los permisos resultantes.

### 6.5. Cuentas editoriales

Las cuentas editoriales deben recibir únicamente las secciones necesarias para su trabajo.

La desaparición del último administrador no constituye autorización para promover a un editor. La recuperación de acceso debe realizarla un operador autorizado desde el servidor.

[Volver al índice](#índice-de-capítulos)

---

## 7. Configuración del frontend

### 7.1. Variables públicas

Crear `DRIC/frontend/.env.production` o definir las variables equivalentes en el sistema de compilación:

```dotenv
NEXT_PUBLIC_API_BASE_URL=https://dric-admin.ejemplo.edu.bo/api
NEXT_PUBLIC_API_URL=https://dric-admin.ejemplo.edu.bo/api
NEXT_PUBLIC_BACKEND_URL=https://dric-admin.ejemplo.edu.bo
```

| Variable | Uso |
|---|---|
| `NEXT_PUBLIC_API_BASE_URL` | Consultas generales a la API y varias funciones públicas. |
| `NEXT_PUBLIC_API_URL` | Verificación de certificados. |
| `NEXT_PUBLIC_BACKEND_URL` | Resolución de medios y configuración del origen de imágenes. |

Las dos variables de API deben apuntar al mismo backend autorizado.

Estas variables son públicas. No deben contener contraseñas, tokens privados ni claves de servicio.

Next.js incorpora las variables `NEXT_PUBLIC_*` durante la compilación; cambiar el dominio exige recompilar el frontend. Véase [variables de entorno de Next.js](https://nextjs.org/docs/app/guides/environment-variables).

### 7.2. Instalar y comprobar

```bash
cd /srv/dric/repo/DRIC/frontend
npm ci
npm run lint
npx tsc --noEmit
npm run build
```

La compilación necesita las dependencias de desarrollo. No utilizar `npm ci --omit=dev` antes de compilar.

### 7.3. Tipografías

El frontend utiliza `next/font/google` para Comfortaa y Poiret One.

La compilación necesita acceso a los servicios de descarga de fuentes. Si la infraestructura de compilación no dispone de Internet, debe prepararse una entrega con fuentes locales mediante una modificación revisada del proyecto.

La plantilla actual de recuperación de contraseña también referencia fuentes de Google. Algunos clientes de correo no las cargan y utilizan las tipografías alternativas de la plantilla.

### 7.4. Ejecutar producción

```bash
npm run start -- --hostname 127.0.0.1 --port 3000
```

La dirección local permite que Nginx publique el servicio sin exponer directamente el puerto de Node.js.

`npm run dev` se reserva para desarrollo.

La aplicación utiliza funciones de servidor; no debe publicarse simplemente copiando los archivos de `public/` a un alojamiento estático. El procedimiento de servidor Node.js está documentado en [despliegue de Next.js](https://nextjs.org/docs/app/getting-started/deploying).

### 7.5. Recursos del backend

El backend contiene un `package.json` para Vite, pero no tiene `package-lock.json`.

No se identificaron llamadas a `@vite` en las vistas revisadas del panel. El procedimiento principal utiliza PHP y los recursos existentes, sin exigir una compilación Vite adicional.

Si una entrega futura incorpora esa compilación, debe fijar y probar sus dependencias. No debe documentarse `npm ci` en el backend mientras no exista su archivo de bloqueo.

[Volver al índice](#índice-de-capítulos)

---

## 8. Publicación con Nginx y servicios

### 8.1. Certificados y DNS

Antes de habilitar los dominios:

1. Crear los registros DNS aprobados.
2. Instalar los certificados TLS y su cadena.
3. Comprobar renovación y alertas de vencimiento.
4. Publicar HTTPS.
5. Redirigir HTTP a HTTPS.

Los siguientes bloques son plantillas. Sus dominios, certificados, usuarios y sockets deben adaptarse al servidor.

### 8.2. Sitio público

```nginx
server {
    listen 80;
    server_name dric.ejemplo.edu.bo;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl;
    server_name dric.ejemplo.edu.bo;

    ssl_certificate /etc/ssl/dric/frontend-fullchain.pem;
    ssl_certificate_key /etc/ssl/dric/frontend-key.pem;

    location / {
        proxy_pass http://127.0.0.1:3000;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 120s;
    }
}
```

### 8.3. Laravel y archivos públicos

```nginx
server {
    listen 80;
    server_name dric-admin.ejemplo.edu.bo;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl;
    server_name dric-admin.ejemplo.edu.bo;

    ssl_certificate /etc/ssl/dric/backend-fullchain.pem;
    ssl_certificate_key /etc/ssl/dric/backend-key.pem;

    root /srv/dric/repo/DRIC/backend/public;
    index index.php;
    charset utf-8;
    client_max_body_size 64m;

    location /storage/ {
        try_files $uri =404;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /index.php {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    location ~ \.php$ {
        return 404;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

La raíz web debe terminar en `backend/public`. Publicar la raíz del repositorio puede exponer configuración y archivos internos.

El bloqueo de otros archivos PHP evita que una carga almacenada se ejecute como script.

Comprobar y recargar:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

### 8.4. Servicio persistente de Next.js

Ejemplo de unidad `dric-frontend.service`:

```ini
[Unit]
Description=DRIC frontend Next.js
After=network.target

[Service]
Type=simple
User=dric
Group=dric
WorkingDirectory=/srv/dric/repo/DRIC/frontend
Environment=NODE_ENV=production
ExecStart=/usr/bin/npm run start -- --hostname 127.0.0.1 --port 3000
Restart=on-failure
RestartSec=5
UMask=0027

[Install]
WantedBy=multi-user.target
```

La ruta de `npm` debe verificarse en el servidor. Una instalación mediante un gestor de versiones puede utilizar una ubicación distinta.

Después de instalar la unidad:

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now dric-frontend
sudo systemctl status dric-frontend
```

PHP-FPM y Nginx también deben quedar administrados por el sistema de servicios.

### 8.5. Proxies confiables

La versión instalada de Laravel lee `config/trustedproxy.php`, que obtiene su valor de `TRUSTED_PROXIES`.

Si Laravel está detrás de un proxy inverso, configurar la IP o el rango autorizado:

```dotenv
TRUSTED_PROXIES=10.0.0.10
```

`REMOTE_ADDR` es una alternativa cuando la infraestructura garantiza que Laravel solo recibe tráfico del proxy inmediato.

Si Nginx atiende HTTPS y conecta directamente con PHP-FPM en el mismo servidor, no debe añadirse una confianza general en proxies sin necesidad.

Debe comprobarse que formularios, redirecciones y enlaces de recuperación se generan con HTTPS.

### 8.6. CORS

El frontend y el backend utilizan orígenes distintos. Las solicitudes desde el navegador requieren una política CORS compatible.

La configuración predeterminada del framework permite orígenes generales para la API. DTIC puede publicar y ajustar la configuración:

```bash
php artisan config:publish cors
```

Revisar:

| Parámetro | Criterio |
|---|---|
| Rutas | Incluir `api/*`. |
| Orígenes | Dominios públicos institucionales autorizados. |
| Métodos | Permitir los métodos realmente utilizados y preflight. |
| Cabeceras | Permitir las cabeceras necesarias para JSON. |
| Credenciales | La API pública no requiere compartir la sesión administrativa. |

`FRONTEND_URL` no configura automáticamente CORS.

CORS controla el comportamiento del navegador; no impide que otro cliente envíe solicitudes a una API pública. La configuración se describe en [rutas y CORS de Laravel](https://laravel.com/php/docs/12.x/routing).

[Volver al índice](#índice-de-capítulos)

---

## 9. Correo, archivos y conectividad

### 9.1. Entrega SMTP

La aplicación necesita un remitente autorizado por el servidor institucional.

| Variable | Finalidad |
|---|---|
| `MAIL_HOST` | Servidor SMTP. |
| `MAIL_PORT` | Puerto autorizado. |
| `MAIL_SCHEME` | Esquema de transporte. |
| `MAIL_USERNAME` | Cuenta de autenticación. |
| `MAIL_PASSWORD` | Credencial protegida. |
| `MAIL_FROM_ADDRESS` | Remitente autorizado. |
| `DRIC_APPOINTMENT_RECIPIENT_EMAIL` | Destinatario de solicitudes de atención. |

Para un servicio con STARTTLS en el puerto 587 se utiliza habitualmente `smtp`. Si DTIC exige TLS implícito en el puerto 465, debe configurar `smtps` y comprobar su compatibilidad con el servicio.

No desactivar la validación de certificados para resolver errores de conexión.

### 9.2. Solicitudes de atención

El formulario exige nombre y correo válidos, además del motivo, consulta y consentimiento.

- El visitante puede utilizar un correo personal.
- El destinatario se configura mediante el entorno.
- No existe una obligación técnica de usar el dominio `umss.edu.bo`.
- La dirección del visitante se coloca como `Reply-To`.
- El envío exitoso no confirma una reserva de horario.
- La implementación revisada entrega la solicitud por correo; no crea una bandeja de citas en PostgreSQL.

Los transportes `log` y `array` no entregan correo real y son rechazados por este flujo.

### 9.3. Recuperación de contraseña

La recuperación utiliza enlaces temporales, con una vigencia configurada de 60 minutos.

La solicitud muestra una respuesta genérica. Esa respuesta no prueba que el correo haya sido recibido.

La aceptación debe comprobar el ciclo completo: solicitud, recepción, enlace, cambio de contraseña e inicio de sesión.

### 9.4. Trabajadores de colas y tareas programadas

Los envíos revisados utilizan `Mail::send` de forma síncrona. No requieren un trabajador de colas para esos dos flujos.

No se encontraron tareas programadas de negocio en `routes/console.php`.

Si se incorporan trabajos en segundo plano o tareas programadas, deberán documentarse su servicio, reintentos, supervisión y almacenamiento.

### 9.5. Límites de carga

Los módulos revisados de normativas e informes admiten PDF de hasta 20 MB por archivo.

El límite total de una solicitud puede ser mayor cuando contiene varios documentos.

Ejemplo inicial de PHP:

```ini
upload_max_filesize = 20M
post_max_size = 64M
max_execution_time = 120
```

También deben revisarse:

- `client_max_body_size` en Nginx.
- `max_input_vars` para formularios extensos.
- Espacio temporal y persistente.
- Límites del balanceador, si existe.

Los límites deben ajustarse mediante pruebas reales del panel.

### 9.6. Acceso de red necesario

| Origen | Destino | Uso |
|---|---|---|
| Visitantes | HTTPS público | Navegación. |
| Visitantes | HTTPS del backend | API y medios. |
| Servidor Next.js | Backend HTTPS | Consulta de contenido. |
| Backend | PostgreSQL | Datos y sesiones. |
| Backend | SMTP | Correo. |
| Entorno de compilación | Registros npm y Composer | Dependencias. |
| Entorno de compilación | Servicios de fuentes | Tipografías de Next.js. |

El puerto de Node.js, PHP-FPM y PostgreSQL deben permanecer restringidos a las conexiones necesarias.

[Volver al índice](#índice-de-capítulos)

---

## 10. Pruebas de aceptación

### 10.1. Comprobaciones técnicas

En un entorno de pruebas con dependencias de desarrollo:

```bash
cd /srv/dric/repo/DRIC/backend
composer validate --no-check-publish
composer check-platform-reqs
php artisan test
```

En el frontend:

```bash
cd /srv/dric/repo/DRIC/frontend
npm ci
npm run lint
npx tsc --noEmit
npm run build
```

Estas instrucciones no representan una certificación de que las pruebas ya hayan pasado en el servidor institucional.

### 10.2. Revisión de dependencias

En un entorno autorizado con acceso de red:

```bash
composer audit --locked --no-dev
```

```bash
npm audit --omit=dev
```

Registrar la fecha, el resultado y las medidas adoptadas. No aplicar correcciones automáticas que cambien versiones sin revisar y probar la entrega.

### 10.3. Verificación HTTP

```bash
curl -I https://dric.ejemplo.edu.bo/es/inicio
curl -I https://dric.ejemplo.edu.bo/en/inicio
curl -I https://dric-admin.ejemplo.edu.bo/admin/login
curl -i https://dric-admin.ejemplo.edu.bo/up
curl -H 'Accept: application/json' https://dric-admin.ejemplo.edu.bo/api/site-settings
```

La ruta `/up` comprueba el arranque de Laravel; no demuestra por sí sola la disponibilidad de PostgreSQL, SMTP ni de todos los servicios.

### 10.4. Matriz funcional

| Área | Prueba mínima |
|---|---|
| Entrada | `/`, `/es` y `/en` conducen a una portada utilizable. |
| Idiomas | Navegación y formularios en español e inglés. |
| Diseño | Escritorio, teléfono e iPad en ambas orientaciones. |
| Medios | Imágenes y PDF accesibles mediante HTTPS. |
| Noticias | Listado, detalle y regreso al listado. |
| Citas | Vacíos, correo inválido, entrega real y `Reply-To`. |
| Certificados | Código válido, desconocido e inactivo; fecha sin desplazamiento de día. |
| Administración | Acceso, cierre de sesión y expiración. |
| Roles | Un editor no puede administrar usuarios, roles ni permisos. |
| Páginas | Crear, editar y guardar correctamente tras resolver el autoload. |
| Correo | Recuperación completa de contraseña. |
| Publicación | Cambios visibles en ambos idiomas. |
| Respaldo | Restauración de prueba de datos y archivos. |

Varias páginas utilizan catálogos incorporados como respaldo. Que la portada muestre contenido no demuestra que la API esté conectada. Debe editarse un dato de prueba en el CMS y verificar su aparición pública.

[Volver al índice](#índice-de-capítulos)

---

## 11. Traslado, actualizaciones y recuperación

### 11.1. Respaldo de PostgreSQL

Ejemplo con autenticación protegida mediante los mecanismos institucionales:

```bash
pg_dump -h servidor-origen -U usuario-respaldo -d dric -Fc -f /ruta-segura/dric.dump
```

No incluir contraseñas en comandos que puedan quedar en el historial.

Los formatos de archivo de `pg_dump` permiten restauración mediante `pg_restore`. Véase [respaldo de PostgreSQL](https://www.postgresql.org/docs/17/app-pgdump.html).

### 11.2. Respaldo de archivos

```bash
tar -czf /ruta-segura/dric-storage.tar.gz -C /srv/dric/repo/DRIC/backend/storage/app public private
```

El respaldo completo debe conservar además:

- Commit publicado.
- Variables privadas y `APP_KEY`, mediante custodia segura.
- Configuración de servicios.
- Configuración de Nginx.
- Procedimiento de certificados.
- Dependencias fijadas.

Los respaldos contienen información sensible y deben cifrarse, restringirse y almacenarse fuera del directorio público.

### 11.3. Traslado desde Railway

1. Preparar los servicios institucionales y sus dominios.
2. Identificar los commits de frontend y backend.
3. Definir una ventana sin cambios editoriales.
4. Respaldar PostgreSQL.
5. Exportar el volumen de medios.
6. Transferir los secretos por un canal seguro.
7. Restaurar la base en un destino vacío.
8. Copiar los medios preservando sus rutas.
9. Configurar Laravel con los nuevos dominios.
10. Aplicar migraciones pendientes.
11. Recompilar Next.js con las nuevas direcciones.
12. Probar antes del cambio de DNS.
13. Activar el dominio institucional.
14. Supervisar y mantener una vía de reversión.

### 11.4. Restaurar una base vacía

```bash
pg_restore -h servidor-destino -U usuario-restauracion -d dric --no-owner --no-acl --exit-on-error /ruta-segura/dric.dump
```

Debe ejecutarse sobre una base preparada para la restauración, con permisos adecuados. No sobre una base con datos que deban conservarse.

Las versiones de las herramientas y del servidor deben ser compatibles. Una restauración hacia una versión anterior de PostgreSQL no debe asumirse como válida.

### 11.5. Actualización de una versión

Orden recomendado:

1. Aprobar el commit.
2. Construir y probar en staging.
3. Respaldar datos y archivos.
4. Preparar la nueva entrega.
5. Instalar dependencias fijadas.
6. Aplicar migraciones revisadas.
7. Regenerar cachés de Laravel.
8. Compilar el frontend.
9. Activar la entrega.
10. Reiniciar el servicio Next.js.
11. Recargar PHP-FPM cuando corresponda.
12. Ejecutar las pruebas de aceptación.

La compilación no debe reemplazar los archivos `.next` de un proceso activo sin una estrategia de publicación controlada.

Para entregas por directorios de versión, mantener medios y configuración fuera de las carpetas reemplazables. Conservar la estructura relativa entre frontend y backend.

### 11.6. Reversión

Volver al código anterior no revierte automáticamente una migración de base de datos.

Antes de cada actualización, documentar:

| Elemento | Decisión |
|---|---|
| Código | Commit o artefacto anterior. |
| Base | Compatibilidad con la versión anterior o restauración necesaria. |
| Medios | Archivos añadidos, reemplazados o eliminados. |
| Ventana | Tiempo máximo aceptable de interrupción. |
| Autorización | Responsable de activar la reversión. |

[Volver al índice](#índice-de-capítulos)

---

## 12. Operación y diagnóstico

### 12.1. Supervisión habitual

| Frecuencia orientativa | Actividad |
|---|---|
| Continua | Disponibilidad HTTPS, errores y estado de servicios. |
| Diaria | Resultado de respaldos y capacidad de almacenamiento. |
| Periódica | Restauración de prueba. |
| Por publicación | Pruebas funcionales y registro de versiones. |
| Según política DTIC | Actualización de sistema, PHP, Node.js y dependencias. |
| Según política institucional | Revisión de cuentas y permisos. |

### 12.2. Registros

| Servicio | Consulta |
|---|---|
| Next.js | `journalctl -u dric-frontend` |
| Laravel | `storage/logs/` |
| Nginx | Registros de acceso y error configurados por DTIC. |
| PHP-FPM | Registros del servicio. |
| SMTP | Trazabilidad del servidor o proveedor institucional. |
| PostgreSQL | Registros y métricas del servicio. |

No compartir registros completos sin revisar datos personales, tokens y credenciales.

### 12.3. Diagnóstico rápido

| Síntoma | Comprobación |
|---|---|
| Error 502 en el sitio | Estado de `dric-frontend` y puerto local 3000. |
| Error 502 en administración | Estado de PHP-FPM y socket configurado. |
| Error 500 | Registro de Laravel, extensiones, conexión a base y permisos. |
| Error 419 | Cookies, HTTPS, sesiones, dominio y tiempo de expiración. |
| Error 413 | Límites de Nginx, balanceador y PHP. |
| Formularios demasiado grandes | `post_max_size`, `max_input_vars` y número de archivos. |
| Imágenes rotas | Archivo físico, enlace `public/storage`, dominio y permisos. |
| Imágenes fallan solo en Next.js | Origen permitido en `next.config.ts` y compilación. |
| Certificados apuntan a localhost | `NEXT_PUBLIC_API_URL` utilizada durante el build. |
| Citas no llegan | SMTP, destinatario, remitente y registros de entrega. |
| Recuperación confirma pero no llega correo | La respuesta es genérica; revisar entrega SMTP. |
| Enlaces administrativos usan HTTP | `APP_URL`, proxy y cabeceras reenviadas. |
| Creación o edición de páginas falla | Autoload de los validadores señalado en este manual. |
| Cambiar `.env` no produce efecto | Caché de Laravel o necesidad de recompilar Next.js. |
| Contenido retirado reaparece | Catálogos de respaldo del frontend y fuente CMS. |

### 12.4. Sesiones y cookies

El panel administrativo utiliza sesiones y cookies técnicas. No debe describirse el sistema completo como una aplicación sin cookies.

Las credenciales, sesiones y límites de intentos dependen de una configuración persistente y coherente entre instancias.

### 12.5. Protección operativa

- Mantener `APP_DEBUG=false`.
- Conservar los secretos fuera de Git y de la raíz pública.
- Publicar únicamente los directorios previstos.
- Restringir PostgreSQL y los servicios internos.
- Mantener SMTP bajo control institucional.
- Revisar las cuentas con privilegios.
- Aplicar límites de solicitudes conforme al uso previsto.
- Probar las restauraciones.
- Mantener la renovación de TLS supervisada.

Estas medidas acompañan al código y no sustituyen la revisión de seguridad de cada nueva entrega.

[Volver al índice](#índice-de-capítulos)

---

## 13. Entrega formal a DTIC

### 13.1. Información que debe acompañar la publicación

| Elemento | Registro requerido |
|---|---|
| Código | Repositorio y commit aprobado. |
| Dominios | Sitio público, administración y API. |
| Plataforma | Versiones reales de sistema, PHP, Node.js y PostgreSQL. |
| Dependencias | Archivos de bloqueo coherentes. |
| Base | Nombre, ubicación y procedimiento de acceso. |
| Archivos | Ubicación persistente y política de respaldo. |
| Correo | Remitente, destinatario, responsable y configuración. |
| Servicios | Nginx, PHP-FPM y proceso Next.js. |
| TLS | Emisor, renovación y alertas. |
| Operación | Responsables, monitoreo y canal de incidentes. |
| Recuperación | Respaldos, prueba de restauración y reversión. |
| Aceptación | Resultados y pendientes documentados. |

### 13.2. Lista de cierre

- [ ] Se resolvió la desincronización de Composer.
- [ ] Se corrigió y probó el autoload de validadores de páginas.
- [ ] Se registró el commit de entrega.
- [ ] Las dependencias y extensiones están verificadas.
- [ ] La base y los medios están respaldados.
- [ ] Los dominios funcionan mediante HTTPS.
- [ ] Las variables públicas contienen los dominios definitivos.
- [ ] El frontend fue compilado para el entorno institucional.
- [ ] Los archivos cargados sobreviven a una publicación.
- [ ] El correo llega al destinatario autorizado.
- [ ] La recuperación de contraseña funciona.
- [ ] Los permisos de administrador y editor fueron comprobados.
- [ ] Las fechas de certificados coinciden entre panel y sitio.
- [ ] Las pruebas de escritorio, móvil e iPad están completadas.
- [ ] Se realizó una restauración de prueba.
- [ ] Se documentaron responsables y pendientes.

---

### Custodia institucional

El código, los contenidos y la infraestructura requieren responsables diferenciados: desarrollo mantiene la aplicación; DRIC administra y valida la información publicada; DTIC opera los servicios, las credenciales y la recuperación.

Los derechos de uso de bibliotecas, tipografías, fotografías, logotipos y documentos deben conservarse con sus licencias o autorizaciones correspondientes. La licencia de una dependencia no determina la titularidad del conjunto del portal.

[Volver al índice](#índice-de-capítulos)

---

Dirección de Relaciones Internacionales y Convenios  
Universidad Mayor de San Simón · Cochabamba, Bolivia
