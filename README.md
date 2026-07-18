# Musicaven 🎧

A music streaming platform — stream tracks, build playlists, and share them with others.

**Stack**
- **Backend:** Symfony 7.4, API Platform, Doctrine ORM (PostgreSQL), LexikJWT authentication
- **Frontend:** Vue 3 + TypeScript (Vite), vue-router, Pinia, Axios, Tailwind CSS + shadcn-vue

---

## Prerequisites

Make sure you have these installed on the machine before setting up the project:

| Tool | Version | Notes |
|---|---|---|
| PHP | >= 8.2 | with `pdo_pgsql` and `pgsql` extensions enabled |
| Composer | 2.x | |
| Node.js | >= 20 (22+ recommended) | with npm |
| Docker Desktop | latest | used to run PostgreSQL locally |
| OpenSSL | bundled with PHP | needed to generate JWT keys |

> **Windows/XAMPP users:** if `php -m` doesn't list `pdo_pgsql`/`pgsql`, uncomment
> `extension=pdo_pgsql` and `extension=pgsql` in your `php.ini` and restart your shell.

---

## 1. Clone the repository

```bash
git clone https://github.com/khalilelhazmiri/musicaven.git
cd musicaven
```

## 2. Backend setup (Symfony)

### Install PHP dependencies

```bash
composer install
```

### Configure environment secrets

The repo's `.env` only contains safe defaults (no real secrets). Create a
`.env.local` file (gitignored) next to it with your own local secret values:

```bash
# .env.local
APP_SECRET=<generate a random 32+ char hex string>
JWT_PASSPHRASE=<generate another random 32+ char hex string>
```

You can generate a random hex string with:

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

### Start PostgreSQL

A `compose.yaml` is provided to run Postgres via Docker:

```bash
docker compose up -d
```

This starts a `database` service matching the default `DATABASE_URL` in `.env`
(`postgresql://app:!ChangeMe!@127.0.0.1:5432/app`). Override any of
`POSTGRES_DB` / `POSTGRES_USER` / `POSTGRES_PASSWORD` / `DATABASE_URL` in
`.env.local` if you want different credentials.

### Generate JWT keys

```bash
php bin/console lexik:jwt:generate-keypair
```

> If you get an OpenSSL error like `error:80000003:system library::No such process`
> (common with XAMPP on Windows), set `OPENSSL_CONF` to point at your PHP's
> `openssl.cnf` first, e.g.:
> ```powershell
> $env:OPENSSL_CONF = "C:\xampp\php\extras\openssl\openssl.cnf"
> ```

### Run database migrations

```bash
php bin/console doctrine:migrations:migrate --no-interaction
```

### Start the backend server

```bash
php -S 127.0.0.1:8000 -t public
```

The API is now available at `http://127.0.0.1:8000/api`.

Quick smoke test:

```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"email":"you@example.com","password":"yourpassword"}'

curl -X POST http://127.0.0.1:8000/api/login_check \
  -H "Content-Type: application/json" \
  -d '{"email":"you@example.com","password":"yourpassword"}'
```

The login call should return a JSON object with a `token` field.

## 3. Frontend setup (Vue)

```bash
cd musicaven-front
npm install
npm run dev
```

The app runs at `http://localhost:5173` by default and talks to the backend
via the `VITE_API_BASE_URL` value in `musicaven-front/.env`
(defaults to `http://127.0.0.1:8000`).

---

## Everyday commands

| Task | Command |
|---|---|
| Start database | `docker compose up -d` (from repo root) |
| Start backend | `php -S 127.0.0.1:8000 -t public` (from repo root) |
| Start frontend | `npm run dev` (from `musicaven-front`) |
| Run frontend build/type-check | `npm run build` (from `musicaven-front`) |
| Create a new migration after entity changes | `php bin/console make:migration` |
| Apply migrations | `php bin/console doctrine:migrations:migrate` |

## Project structure

```
musicaven/
├── src/                  # Symfony application code (Controller, Entity, ApiResource...)
├── config/               # Symfony configuration
├── migrations/           # Doctrine migrations
├── compose.yaml          # PostgreSQL container for local dev
└── musicaven-front/      # Vue 3 + TypeScript frontend
    └── src/
        ├── api/          # Axios client
        ├── stores/       # Pinia stores (auth, etc.)
        ├── router/       # vue-router setup
        ├── components/   # UI components (layout shell + shadcn-vue primitives)
        └── views/        # Page-level views
```

## Roadmap

- [x] Backend auth (register/login via JWT)
- [x] Frontend foundation (routing, state, auth pages)
- [ ] Core music domain (artists, albums, tracks, uploads)
- [ ] Streaming playback
- [ ] Playlists
- [ ] Playlist sharing
- [ ] Search, polish, seed data
