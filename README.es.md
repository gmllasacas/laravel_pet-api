# Pet API

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?style=flat&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat&logo=docker&logoColor=white)
![OAuth2](https://img.shields.io/badge/Auth-Laravel%20Passport-4F46E5?style=flat)

[English](README.md) | Español

API REST en Laravel 8 para la plataforma veterinaria, con integraciones a EzyVet, PayJunction, Firebase, Twilio y Azure Blob Storage.

## Arquitectura

```mermaid
flowchart LR
    Clients["Clientes Web y Móviles"] -->|"HTTPS / OAuth2 (Passport)"| API["API REST Laravel 8"]

    subgraph Core["Servicios Principales"]
        API --> DB[("MySQL 8.0")]
        API --> Queue["Worker de Colas y Tareas Cron"]
    end

    subgraph Integrations["Integraciones Externas"]
        API --> EzyVet["EzyVet (Gestión Clínica)"]
        API --> PayJunction["PayJunction (Pagos)"]
        API --> Azure["Azure Blob Storage (Archivos)"]
        Queue --> Firebase["Firebase (Notificaciones Push)"]
        Queue --> Twilio["Twilio (SMS)"]
        API --> Mail["SMTP (Correo)"]
    end
```

## Requisitos

- **PHP:** `7.4` recomendado (coincide con el entorno Docker `php:7.4-apache`). `composer.json` permite `^7.3|^8.0`.
- **Extensiones de PHP:** `pdo_mysql`, `gd` (con freetype/jpeg), `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- **Composer:** v2
- **Base de datos:** MySQL 8.0
- **Node.js & npm:** Opcional (solo necesario si se compilan assets de frontend con Laravel Mix)

## Opción 1: Ejecutar con Docker (Recomendado)

La configuración de Docker para desarrollo se encuentra en `docker/dev/` y ejecuta PHP 7.4 + Apache (puerto `8090`) y MySQL 8.0 (puerto `8091`).

1. **Crear el archivo de entorno para Docker:**
   `docker/dev/docker-compose.yml` monta `./.env` en `/var/www/html/.env`. Copia `.env.example` a `docker/dev/.env` y configúralo:
   ```bash
   cp .env.example docker/dev/.env
   ```
   Actualiza la configuración de base de datos en `docker/dev/.env` para que coincida con el contenedor MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=app-api-mysql-dev
   DB_PORT=3306
   DB_DATABASE=app
   DB_USERNAME=app
   DB_PASSWORD=app
   ```
   Completa las credenciales de integración necesarias (EzyVet, PayJunction, Twilio, Azure Storage, Firebase, Mail).

2. **Iniciar los contenedores:**
   ```bash
   cd docker/dev
   docker compose up -d --build
   ```

3. **Instalar dependencias e inicializar Laravel dentro del contenedor PHP:**
   ```bash
   docker exec -it app-api-php-apache-dev composer install
   docker exec -it app-api-php-apache-dev php artisan key:generate
   docker exec -it app-api-php-apache-dev php artisan passport:install
   docker exec -it app-api-php-apache-dev php artisan migrate --seed
   ```

4. **Acceder a la API:**
   - URL base: `http://localhost:8090`
   - Health check: `http://localhost:8090/health`
   - Documentación OpenAPI: `http://localhost:8090/docs/v1`

## Opción 2: Ejecutar Localmente (Laragon / PHP CLI)

1. **Crear `.env`:**
   ```bash
   cp .env.example .env
   ```
   Configura tu conexión local de MySQL (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) y las credenciales de terceros requeridas.

2. **Instalar dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Generar claves de la aplicación y Passport:**
   ```bash
   php artisan key:generate
   php artisan passport:install
   ```

4. **Ejecutar migraciones y seeders:**
   ```bash
   php artisan migrate --seed
   ```

5. **Iniciar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   La API estará disponible en `http://127.0.0.1:8000` (o mediante tu virtual host de Laragon).

## Colas y Tareas Programadas

- **Worker de colas:** Si `QUEUE_CONNECTION=database` está habilitado, ejecuta un worker para notificaciones y trabajos de SMS:
  ```bash
  php artisan queue:work
  ```
- **Comandos programados:** Las definiciones de cron para producción están en `docker/cron.d/` (`appointments`, `ezyvet`, `pets`) e invocan comandos como:
  - `php artisan ezyvet:pull <type>`
  - `php artisan appointments:check_upcoming`
  - `php artisan appointments:15_min_to_start`
  - `php artisan membership-plans:upgrade`
  - `php artisan membership-plans:expire`
  - `php artisan pet:check_insurance`

## Ejecutar Pruebas

PHPUnit está configurado en `phpunit.xml` para usar una base de datos SQLite en memoria:

```bash
php artisan test
```
O directamente con PHPUnit:
```bash
./vendor/bin/phpunit
```

## Documentación de la API

- Especificación OpenAPI: `documents/open_api_spec_v1.yaml` (servida en `/docs/v1`)
- Colección y entorno de Postman: `documents/postman/`
