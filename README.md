# Stüssy Senik — Portfolio

A portfolio that keeps its content in PHP arrays and Markdown, with no CMS or client framework.

**Reviewed 2026-11-27** · 2026-05-21 → 2026-05-21 · 1 commit

- **What it is** — Laravel 13 and Blade site with eight routes and flat-file content under `content/`.
- **Focus** — Make a personal site editable in any text editor and deployable on a $6 VPS.
- **Learning outcome** — Add a work by editing `content/data/works.php`; no migration or admin panel required.
- **Innovation** — SQLite serves sessions, queues, and cache only, so portfolio data never touches a database table.
- **Build** — one-day build, 1 commit

## Screenshots / evidence

Executed `php artisan --version` on 2026-11-27:

```
Laravel Framework 13.11.2
```

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
composer run dev
```

## Details
- League CommonMark converts the Markdown pages; Tailwind v4 handles styling. Content changes appear immediately in local development.
