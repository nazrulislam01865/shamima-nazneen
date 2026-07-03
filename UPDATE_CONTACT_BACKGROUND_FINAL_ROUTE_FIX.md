# Contact background final route fix

Fixed the contact section background so admin changes apply immediately.

## What changed
- Added `ContactBackgroundController`.
- Added route: `/contact-background-image`.
- The contact panel now uses CSS variable `--contact-bg-image` that points to the dynamic route.
- The dynamic route reads `site_settings.contact_background_path` directly from the database on each request.
- The response is sent with no-cache headers so the browser does not keep the old contact background.
- Frontend CSS/JS assets now load with filemtime query strings to reduce stale browser cache issues.

## Updated files
- `app/Http/Controllers/ContactBackgroundController.php`
- `routes/web.php`
- `resources/views/frontend/home-sections/contact.blade.php`
- `resources/views/layouts/frontend.blade.php`
- `public/assets/css/site-overrides.css`

## After deploy
```bash
php artisan optimize:clear
```

If `optimize:clear` fails because the view cache folder is missing:

```bash
mkdir -p storage/framework/views storage/framework/cache/data storage/framework/sessions storage/logs bootstrap/cache
php artisan optimize:clear
```
