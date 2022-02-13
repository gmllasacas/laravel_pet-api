# Pet API

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?style=flat&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat&logo=docker&logoColor=white)
![OAuth2](https://img.shields.io/badge/Auth-Laravel%20Passport-4F46E5?style=flat)

English | [Español](README.es.md)

Laravel 8 REST API for the veterinary platform, integrating with EzyVet, PayJunction, Firebase, Twilio, and Azure Blob Storage.

## Architecture

```mermaid
flowchart LR
    Clients["Web and Mobile Clients"] -->|"HTTPS / OAuth2 (Passport)"| API["Laravel 8 REST API"]

    subgraph Core["Core Services"]
        API --> DB[("MySQL 8.0")]
        API --> Queue["Queue Worker and Cron Jobs"]
    end

    subgraph Integrations["External Integrations"]
        API --> EzyVet["EzyVet (Practice Management)"]
        API --> PayJunction["PayJunction (Payments)"]
        API --> Azure["Azure Blob Storage (Media)"]
        Queue --> Firebase["Firebase (Push Notifications)"]
        Queue --> Twilio["Twilio (SMS)"]
        API --> Mail["SMTP (Email)"]
    end
```

## Requirements

- **PHP:** `7.4` recommended (matches the Docker runtime `php:7.4-apache`). `composer.json` allows `^7.3|^8.0`.
- **PHP Extensions:** `pdo_mysql`, `gd` (with freetype/jpeg), `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- **Composer:** v2
- **Database:** MySQL 8.0
- **Node.js & npm:** Optional (only needed if compiling frontend assets with Laravel Mix)

## Option 1: Run with Docker (Recommended)

The development Docker setup lives in `docker/dev/` and runs PHP 7.4 + Apache (port `8090`) and MySQL 8.0 (port `8091`).

1. **Create the Docker dev environment file:**
   `docker/dev/docker-compose.yml` mounts `./.env` into `/var/www/html/.env`. Copy `.env.example` to `docker/dev/.env` and configure it:
   ```bash
   cp .env.example docker/dev/.env
   ```
   Update the database settings in `docker/dev/.env` to match the MySQL container:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=app-api-mysql-dev
   DB_PORT=3306
   DB_DATABASE=app
   DB_USERNAME=app
   DB_PASSWORD=app
   ```
   Fill in any integration credentials you need (EzyVet, PayJunction, Twilio, Azure Storage, Firebase, Mail).

2. **Start the containers:**
   ```bash
   cd docker/dev
   docker compose up -d --build
   ```

3. **Install dependencies and initialize Laravel inside the PHP container:**
   ```bash
   docker exec -it app-api-php-apache-dev composer install
   docker exec -it app-api-php-apache-dev php artisan key:generate
   docker exec -it app-api-php-apache-dev php artisan passport:install
   docker exec -it app-api-php-apache-dev php artisan migrate --seed
   ```

4. **Access the API:**
   - Base URL: `http://localhost:8090`
   - Health check: `http://localhost:8090/health`
   - OpenAPI docs: `http://localhost:8090/docs/v1`

## Option 2: Run Locally (Laragon / PHP CLI)

1. **Create `.env`:**
   ```bash
   cp .env.example .env
   ```
   Configure your local MySQL connection (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and any required third-party credentials.

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Generate application & Passport keys:**
   ```bash
   php artisan key:generate
   php artisan passport:install
   ```

4. **Run migrations and seeders:**
   ```bash
   php artisan migrate --seed
   ```

5. **Start the development server:**
   ```bash
   php artisan serve
   ```
   The API will be available at `http://127.0.0.1:8000` (or via your Laragon virtual host).

## Queues & Scheduled Tasks

- **Queue worker:** If `QUEUE_CONNECTION=database` is enabled, run a worker for notifications and SMS jobs:
  ```bash
  php artisan queue:work
  ```
- **Scheduled commands:** Production cron definitions are in `docker/cron.d/` (`appointments`, `ezyvet`, `pets`) and invoke commands such as:
  - `php artisan ezyvet:pull <type>`
  - `php artisan appointments:check_upcoming`
  - `php artisan appointments:15_min_to_start`
  - `php artisan membership-plans:upgrade`
  - `php artisan membership-plans:expire`
  - `php artisan pet:check_insurance`

## Running Tests

PHPUnit is configured in `phpunit.xml` to use an in-memory SQLite database:

```bash
php artisan test
```
Or directly via PHPUnit:
```bash
./vendor/bin/phpunit
```

## API Documentation

- OpenAPI spec: `documents/open_api_spec_v1.yaml` (served at `/docs/v1`)
- Postman collection & environment: `documents/postman/`
