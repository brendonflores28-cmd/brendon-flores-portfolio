# Brendon Flores Portfolio

- `frontend/` Vue 3 + Vite static site (deployed to GitHub Pages).
- `backend/` Laravel API: `GET /api/portfolio`, `POST /api/contact` (validated, throttled, honeypot, stored in DB).
- Content lives in `backend/config/portfolio.php`; run `php artisan portfolio:export` to regenerate `frontend/src/data/content.json`.
- Media: `npm run media` rebuilds optimized webp/mp4 from the original folders.
- Set `VITE_API_URL` at build time to point the contact form at a deployed Laravel API; without it the form falls back to the visitor's email app.
