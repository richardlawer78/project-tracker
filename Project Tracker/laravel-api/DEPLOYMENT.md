# Deploying to Render with Docker

Create a Render **Web Service** from this repository and configure it to use
Docker. Set the service's **Root Directory** to `Project Tracker/laravel-api`;
Render will use the `Dockerfile` and `.dockerignore` in that directory. The
container builds the Inertia/Vue assets from this Laravel app's `resources/`
directory; the separate `vue-app` directory is not part of this service.

Set these values in the Render dashboard's environment settings:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY` to a generated Laravel key (`php artisan key:generate --show`)
- `APP_URL` to the public Render URL
- `DB_CONNECTION=pgsql` and the database host, port, name, username, and
  password supplied by a Render PostgreSQL database
- `SESSION_DRIVER=database`, `CACHE_STORE=database`, and
  `QUEUE_CONNECTION=database` (or configure external services if preferred)

Do not add `.env` files or secret values to the repository or Docker image.
The `.dockerignore` excludes environment files from the build context.

Configure `php artisan migrate --force` as the service's **Pre-Deploy Command**
so schema updates run against the production database before each deployment.
The image binds Apache to Render's `PORT` value at startup (with `10000` as a
local default). Laravel's `storage` and `bootstrap/cache` directories are
writable by Apache.

The container filesystem is ephemeral. Use PostgreSQL for application data and
an object-storage service or a supported persistent disk for uploaded files
that must survive deploys and restarts.
