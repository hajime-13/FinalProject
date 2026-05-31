# Railway deployment notes (Laravel)

This repo uses a **Dockerfile** approach for Railway.

## 1) Add/verify Railway variables
Railway should set at least:

- `APP_KEY` (required)
- `APP_URL` (e.g. https://your-app.up.railway.app)
- `APP_ENV=production`
- `APP_DEBUG=false`

## 2) SQLite vs DB
Your `.env.example` uses:
- `DB_CONNECTION=sqlite`

Railway containers are ephemeral; SQLite will work only if you use a **persistent volume** for `database/database.sqlite`.

**Recommended:** switch to a hosted DB on Railway (Postgres/MySQL) by changing:
- `DB_CONNECTION` to `pgsql` or `mysql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

## 3) Migrations
Run migrations during deploy (Railway “Run command” / deploy command):

```bash
php artisan migrate --force
```

If you want sessions cache/config cached too:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 4) Storage & uploads
Ensure `storage/` is writable by the container (Dockerfile already sets ownership).
If you upload files, consider using a Railway volume or S3 (since `.env.example` defaults to `FILESYSTEM_DISK=local`).

## 5) Vite assets
The Dockerfile runs:
- `npm install`
- `npm run build`
so production assets are built into `public/build`.

