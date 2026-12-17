# Formline — UX/UI Design Agency Website

A premium single-page website for a UX/UI design studio, built with **Laravel 13**, Blade, hand-written CSS and vanilla JavaScript. No frontend frameworks and no build step.

## Requirements

- PHP 8.3+
- Composer 2
- MySQL 8 (or SQLite for quick local testing)

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
# create the database named in .env (DB_DATABASE=formline), then:
php artisan migrate
php artisan serve
```

Open http://127.0.0.1:8000.

To try it without MySQL, set `DB_CONNECTION=sqlite` in `.env`, remove the other `DB_*` lines, and run `php artisan migrate` (it offers to create `database/database.sqlite`).

## Tests

```bash
php artisan test
```

The feature tests cover page rendering, JSON and standard form submissions, validation errors, the honeypot and output escaping.

## Project structure

| Path | Purpose |
| --- | --- |
| `config/agency.php` | **All site content**: navigation, services, projects, process, testimonials, stats, contact details and social links. Edit this file to change copy. |
| `routes/web.php` | `GET /` (home) and `POST /contact` (throttled to 6 requests per minute) |
| `app/Http/Controllers/HomeController.php` | Renders the page with the content config |
| `app/Http/Controllers/ContactController.php` | Stores inquiries; returns JSON for AJAX or redirects back with a flash message |
| `app/Http/Requests/StoreContactInquiryRequest.php` | Server-side validation rules and messages |
| `app/Models/ContactInquiry.php` | Eloquent model, plus the project type and budget options |
| `database/migrations/*_create_contact_inquiries_table.php` | `contact_inquiries` table |
| `resources/views/layouts/app.blade.php` | HTML shell, SEO, Open Graph and JSON-LD metadata |
| `resources/views/home.blade.php` | Page composition |
| `resources/views/sections/` | One partial per section (hero, about, services, work, process, testimonials, cta, contact) |
| `resources/views/partials/` | Header, footer, logo |
| `resources/views/components/` | `<x-icon>` (inline Lucide-style SVG icons) and `<x-form-field>` |
| `public/css/style.css` | Mobile-first design system and all styles |
| `public/js/main.js` | All interactions (vanilla JS) |
| `public/images/` | Placeholder project artwork (SVG), favicon and Open Graph image |

## Contact form

- CSRF protected with Laravel's `@csrf` token.
- Validated server-side; the JS layer submits with `fetch` and shows Laravel's 422 errors inline. Without JavaScript the form still posts normally and redirects back to `#contact` with errors or a success message.
- A hidden honeypot field (`website`) rejects simple bots.
- Inquiries are saved to `contact_inquiries` with `status = new`, IP address and user agent.

View saved inquiries quickly with:

```bash
php artisan tinker --execute="App\Models\ContactInquiry::latest()->get(['full_name','email','project_type','budget_range','created_at'])->each(fn(\$i)=>dump(\$i->toArray()));"
```

## Replacing placeholder content

- Projects: change entries in `config/agency.php` → `projects`, and drop real images (ideally 1200×900 WebP/JPG) into `public/images/work/`.
- Testimonials: set `avatar` to an image path (e.g. `images/avatars/sofia.jpg`) to replace the initials avatar.
- Contact details and social URLs: `config/agency.php` → `contact` / `social`.

## Design system

- Type: Inter Tight (display and UI) with Instrument Serif italic accents, via Google Fonts.
- Colour: ink `#0d0d12`, paper `#f5f3ee`, accent indigo `#5b4bff`, highlight lime `#c6f432`.
- Tokens for spacing, type scale, radii, shadows and easing live at the top of `style.css`.

## Interactions

Sticky header with background on scroll, active nav state, animated full-screen mobile menu (focus-trapped, Esc to close), smooth scrolling, hero entrance animation, scroll reveals with IntersectionObserver, animated counters, light parallax, portfolio filters, scroll-snap testimonial slider with buttons, dots and arrow keys, process timeline progress, AJAX contact form and back-to-top. Everything respects `prefers-reduced-motion`.
