# Rent

Laravel vehicle-rental application.

## Deploying to Vercel

The project is configured to run as a FrankenPHP container. Vercel builds the
image using `Dockerfile`; `Caddyfile` serves Laravel's `public` directory, and
`vercel.json` sends incoming requests to the container. The Docker build also
compiles the Vite assets.

Before deploying:

1. Create an externally accessible MySQL database. The container uses MySQL by
   default; the bundled SQLite database is excluded from the Docker build.
2. Set these environment variables in the Vercel project settings for the
   environments you deploy:

   | Variable | Value |
   | --- | --- |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | Generate with `php artisan key:generate --show`; store the result only in Vercel |
   | `APP_URL` | The deployed Vercel URL |
   | `DB_CONNECTION` | `mysql` |
   | `DB_HOST` | Your database host |
   | `DB_PORT` | Your database port, usually `3306` |
   | `DB_DATABASE` | Your database name |
   | `DB_USERNAME` | Your database username |
   | `DB_PASSWORD` | Your database password |

   The container defaults to `SESSION_DRIVER=database`,
   `CACHE_STORE=array`, and `QUEUE_CONNECTION=sync`. Database migrations
   create the session table. Override these only when you have configured
   compatible external services.
3. Run migrations against the production database from a trusted environment
   with the production database variables configured:

   ```sh
   php artisan migrate --force
   ```

   Run this as a separate release step, not when the container starts.
4. Deploy with the Vercel CLI:

   ```sh
   vercel deploy --prod
   ```

Never commit `.env` or production credentials. Vercel container storage is
ephemeral, so user-uploaded files need external object storage rather than the
local filesystem. Queue processing also needs a separate worker if the
application later dispatches asynchronous jobs.
