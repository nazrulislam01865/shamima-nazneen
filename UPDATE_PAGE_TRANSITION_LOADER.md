# White Page Transition Loader Update

Implemented a lightweight white page-to-page transition loader for the public/frontend website.

## Files changed

- `resources/views/layouts/frontend.blade.php`
  - Added the global loader HTML after the opening `<body>` tag.

- `public/assets/css/site-overrides.css`
  - Added the white overlay style, gold rotating ring, center dot, responsive sizing, and reduced-motion support.

- `public/assets/js/site.js`
  - Added internal-link detection and transition handling.
  - Shows the loader for normal internal page navigation.
  - Skips hash links, external links, new-tab links, download links, `mailto:`, `tel:`, and modified clicks.
  - Shows the loader on valid form submit.
  - Hides the loader correctly when returning with browser back/forward cache.

## Build note

No frontend build is required. This project loads `public/assets/css/site-overrides.css` and `public/assets/js/site.js` directly with `filemtime()` cache versioning.
