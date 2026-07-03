# Update: Work Thumbnails, Serif Menu Font, Separate Footer Logo

Implemented changes:

1. Work list thumbnails
   - Added a work image thumbnail after the year and before the work title in the public Works credit list.
   - Uses each work's existing `image_path` and the existing missing-image fallback text.
   - Responsive layout keeps the order: year, image, title.

2. Public menu font
   - Updated public menu links and the Media Inquiry button to use the elegant serif heading font style used by the main page title.

3. Separate footer logo
   - Added a new `footer_logo_path` column to `site_settings`.
   - Added footer logo upload and Image Gallery selection fields in Admin → Site Identity & SEO.
   - Footer now uses the footer logo when set, otherwise it falls back to the header logo.

Deployment note:
- Run `php artisan migrate --force` after deploying this update.
