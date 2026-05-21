# Stüssy Senik — Portfolio

Personal portfolio of Stüssy Senik — Design Engineer, Creative Producer, Creative Technologist based in NYC / Prague.

Built with **Laravel 13+** and **Tailwind CSS v4**. Flat-file content system. No CMS. No JS frameworks. No build step for content — just Markdown and Blade over the wire.

## Architecture

```
content/               ← Canonical data source (edit these files)
  data/
    profile.php        ← Identity, taglines, social links
    works.php          ← Portfolio projects with media, links, tools
    skills.php         ← Skills by category with proficiency
    tools.php          ← Tools/frameworks/hardware by expertise
    likes.php          ← Inspirations, influences, references
  pages/
    about.md           ← Bio
    colophon.md        ← Tech stack disclosure
    process.md         ← Design/engineering process
```

All content loads from flat PHP arrays and Markdown. No database tables for portfolio data — SQLite handles sessions, queues, and cache only.

## Tech Stack

- **Laravel 13** · PHP 8.3+
- **Tailwind CSS v4** with Typography plugin
- **SQLite** — zero-config database
- **Blade** templates — server-rendered HTML
- **League CommonMark** — Markdown to HTML
- **Vite** — asset bundling

## Quick Start

```bash
# Clone and install
git clone <repo-url>
cd laravel-portfolio-forever
composer install
cp .env.example .env
php artisan key:generate

# Create SQLite database
touch database/database.sqlite
php artisan migrate

# Install frontend dependencies and build
npm install
npm run build

# Run the development server
composer run dev
```

Visit [http://localhost:8000](http://localhost:8000).

## Editing Content

All portfolio content is plain text, version-controlled, and editable in any editor:

- **Projects** → `content/data/works.php`
- **Skills / Tools** → `content/data/skills.php`, `content/data/tools.php`
- **Bio / About** → `content/pages/about.md`
- **Profile** → `content/data/profile.php`

Changes appear immediately — no cache clearing needed in local development.

## Routes

| Path | Page |
|------|------|
| `/` | Home — hero, featured works, skills preview |
| `/works` | All works — filterable by category |
| `/works/{slug}` | Single work detail with media |
| `/skills` | Skills and tools |
| `/likes` | Inspirations and influences |
| `/about` | Bio |
| `/colophon` | Tech stack disclosure |
| `/process` | Design and engineering process |

## Deployment

```bash
cp .env.example .env.production
# Configure production settings
npm run build
php artisan config:cache
php artisan route:cache
```

Host on any PHP 8.3+ server with SQLite support. Runs on a $6 VPS.
