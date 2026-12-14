# AGENTS.md

## What this is

- Laravel 13 marketing site for endocrinologist Florencia Croce: `/` (`home`), `/acerca`, `/servicios`, `/contacto`.
- Copy is Spanish (Argentina, voseo). Keep the doctor's voice; never invent medical claims, credentials, or testimonials.
- Owner's direction: add a public blog and an authenticated admin so the doctor can publish articles and edit site data without code changes. Visual/UX reference: https://dramarianalopez.com.ar/es/blog.php — use its article-list → article-detail patterns (cards with image, title, date/author, excerpt, "Leer nota", pagination), not its branding, assets, or copy.
- Preserve the existing palette from `tailwind.config.js`. Use these exact tokens (including the misspelled `color_subitutlo`); do not introduce a new palette or hardcode unrelated hex values:
  `color_principal` #907EE9 · `color_fondo` #FFEEFF · `color_tipografia` #1D1C29 · `color_icono` #71F0C0 · `color_subitutlo` #0247FF.

## Architecture

- Laravel 13.46 on PHP 8.3+. The app uses the Laravel 13 skeleton: routing, middleware, and exception configuration live in `bootstrap/app.php`; app providers are registered in `bootstrap/providers.php`. There is no `app/Http/Kernel.php`, `app/Console/Kernel.php`, or `app/Exceptions/Handler.php`; don't reintroduce them.
- All public routes are closures in `routes/web.php`. Page views are `resources/views/<name>/<name>.blade.php`; they extend `resources/views/home.blade.php` (there is no `layouts/` directory) and fill `@yield('content')`. Navbar/footer are class components in `app/View/Components/Home/`.
- Tailwind 3 + Vite 5; `@vite` is in the layout and static images are in `public/img` (WebP). JS is only the axios bootstrap plus an inline navbar script; there is no SPA or frontend framework. `public/build` is generated and ignored.
- Typography is currently inconsistent: Tailwind maps `font-titulo`/`font-texto` to Futura (not loaded as a webfont), the layout loads Rubik and Neuton, and the footer uses undefined `font-Rubrik`. Fix the font chain in Tailwind/layout before relying on typography in a redesign.
- Auth is scaffolding only: migrations for `users`, `roles`, `permissions`, and pivots exist, but there are no auth routes, controllers, admin UI, role models, or relations. `UserSeeder` is not called by `DatabaseSeeder`, and no Breeze/Jetstream/Filament is installed. Build on this schema; don't add a parallel auth stack.
- `UserSeeder.php` contains hardcoded dev accounts and plaintext passwords. Treat it as dev-only, rotate/remove it before deployment, and never reuse those credentials in production.
- Site name, contact details, and nav links are duplicated in the navbar, footer, and contact views. When making site data editable, centralize it in one source and render it through the shared components.

## Commands and verification

- Setup: `composer install`, `npm install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate`.
- Composer's platform is pinned to PHP 8.3.0 in `composer.json` so the lock stays installable on Laravel 13's minimum PHP. Don't raise or remove it unless the project intentionally drops PHP 8.3.
- Dev: run `php artisan serve` and `npm run dev` in separate terminals, or serve `public/` through XAMPP Apache. Production assets: `npm run build`.
- Local app DB is MySQL `fbcroce_endocrino` (XAMPP). Tests use SQLite in-memory (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` in `phpunit.xml`), so they do not need MySQL.
- Feature tests call `withoutVite()`, so `php artisan test` does not require built assets. Browser pages still need `npm run dev` or `npm run build`.
- Single test: `php artisan test --filter=ExampleTest`. The suite is only the stock unit/feature examples.
- Format only touched files: `vendor/bin/pint app routes database`. `vendor/bin/pint --test` currently fails in 7 pre-existing files (`config/auth.php`, `UserFactory.php`, `routes/web.php`, both seeders, and the roles/permissions migrations); don't reformat the repo wholesale.
- No JS lint/typecheck and no CI are configured. `README.md` is stock Laravel; this file is authoritative.

## CMS work

- No article/post table, model, controller, admin area, or upload flow exists yet.
- Use slugs for public article URLs; paginate the index and show image, title, date/author, and excerpt like the reference site.
- Store uploaded media on the `public` disk and run `php artisan storage:link`; keep static brand/site images under `public/img`.
- Protect admin routes with `auth` and authorize against the existing roles/permissions schema.
- Update the shared layout/components so design changes apply to every page, not just the page being edited.
