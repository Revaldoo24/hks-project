# Aurora Beauty Group Platform

Corporate holding website + subholding product portal built with Laravel 12 (Blade, MVC, bilingual), including a dedicated admin panel at `/admin`.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](#license)

## Overview

This project delivers:

- Public holding site (`/id`, `/en`) with corporate storytelling layout.
- Full subholding portal (catalog, product details, FAQ, service center, EV showroom, support, dealer inquiry, legal pages).
- Separate authenticated admin area (`/admin`) for content management.
- Dynamic CMS-like modules for banner, CTA, article, subholding, product, jobs, and applicants.

Architecture principles:

- Clean MVC with separate public/admin controllers.
- Public/admin route split.
- Form Request validation and sanitized input.
- Minimal logic in Blade (view models prepared in controllers).

## Core Features

### Public Holding

- Hero with dynamic video/banner.
- About, value proposition, brand ecosystem, innovation, impact, careers, and news sections.
- Cross-CTA to all subholdings.
- Bilingual (`id`, `en`) + basic SEO meta per page.

### Public Subholding Portal

- Product catalog with category filter + search.
- Product detail page with:
  - Gallery
  - Feature highlights
  - Technical specs
  - Warranty and pricing label
- News/article feed per subholding.
- Product registration form (for warranty activation workflow).
- Service center finder (city filter).
- EV showroom finder (city filter + test ride flag).
- FAQ section.
- Customer support contact section.
- Dealer/distributor inquiry form.
- Legal pages:
  - Privacy Policy
  - Terms & Conditions
  - Sitemap
- Cross-CTA:
  - Back to holding
  - Navigate to other subholdings

### Admin Panel (`/admin`)

- Auth via Laravel Breeze.
- Dashboard + statistics.
- CRUD modules:
  - Banner
  - CTA
  - Article
  - Subholding
  - Product
  - Job
- Applicants:
  - listing
  - filtering
  - CV download (private storage)
  - XLSX export (`maatwebsite/excel`)

## Tech Stack

| Layer | Stack |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Auth | Laravel Breeze (Blade) |
| DB | SQLite (default local), MySQL-ready |
| Export | maatwebsite/excel |
| Build Tool | Vite |

## Route Map (High Level)

### Public

- `/{locale}` home
- `/{locale}/subholdings/{subholding}`
- `/{locale}/subholdings/{subholding}/products/{product}`
- `/{locale}/articles`
- `/{locale}/careers`
- `/{locale}/legal/privacy-policy`
- `/{locale}/legal/terms-conditions`
- `/{locale}/legal/sitemap`

### Admin

- `/admin/login`
- `/admin/dashboard`
- `/admin/banners`
- `/admin/ctas`
- `/admin/articles`
- `/admin/subholdings`
- `/admin/subholdings/{subholding}/products`
- `/admin/jobs`
- `/admin/applicants`

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Then open:

- Public: `http://localhost:8000/id`
- Admin: `http://localhost:8000/admin/login`

## Seeded Admin Account

- Email: `admin@holding.local`
- Password: `password`

## Important Commands

```bash
# development
composer run dev

# tests
php artisan test --compact

# production build
npm run build

# clear + recache views
php artisan view:clear
php artisan view:cache
```

## Demo Content Notes

- Seeders provide dummy beauty-company content for holding and subholding sections.
- Demo media is fetched by `DemoMediaSeeder` and stored locally.
- Generated media files are ignored from git to keep repository clean.

## Testing Status

Current feature test suite passes locally:

- `31 passed` feature tests.

## Project Structure

```text
app/
  Http/
    Controllers/
      Public/
      Admin/
    Requests/
      Public/
      Admin/
routes/
  public.php
  admin.php
resources/views/
  public/
  admin/
database/
  migrations/
  seeders/
```

## License

MIT.
