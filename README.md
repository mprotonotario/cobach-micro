# Cobach Micro

Proyecto Laravel 13 + Filament 5 + MySQL 8 + Nginx dockerizado, con autenticación, CRUD de usuarios, roles y permisos (`superuser` y `administrador`).

## Estructura del proyecto

- `docker-compose.yml` y `docker/` — Servicios Docker (`app` PHP 8.4-FPM, `nginx`, `mysql`).
- `app/` — Aplicación Laravel y panel administrativo Filament.

## Puesta en marcha

1. Copiar los archivos de entorno:

   ```bash
   cp .env.example .env
   cp app/.env.example app/.env
   ```

2. Construir y levantar los contenedores:

   ```bash
   docker-compose up -d --build
   ```

3. Ejecutar migraciones y seeders:

   ```bash
   docker-compose exec app php artisan migrate --seed
   ```

4. Abrir en el navegador:

   - Panel administrativo: `http://localhost:8080/admin/login`

## Credenciales iniciales (Seeder)

- **Superuser**: `superuser@cobach.local` / `password`
- **Administrador**: `admin@cobach.local` / `password`

## Pruebas

```bash
docker-compose exec app php artisan test
```
