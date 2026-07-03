# Update: Admin-controlled Contact Background Image

This update adds a separate admin option to control the background image behind the public Official Contact form.

## What changed

- Added `contact_background_path` to `site_settings` through a new migration.
- Added Admin → Site Identity & SEO fields:
  - Choose contact background from Image Gallery
  - Or upload a new contact background image
  - Remove current contact background image
- The public contact section now uses the admin-selected/uploaded image.
- If no custom contact background is selected, the old default background remains unchanged.
- Uploaded contact background images are registered in the Image Gallery under `Contact Section`.

## Deployment command

After uploading/deploying this code, run:

```bash
php artisan migrate --force
php artisan optimize:clear
```
