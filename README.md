# Smart Ticket Triage & Dashboard

Laravel 11 (PHP 8.2) + Vue 3 (Options API) + Vite. No CSS framework; BEM only.

## Quick Start (≤ 10 steps)
1) `cp .env.example .env`
2) `mkdir -p database && type NUL > database\database.sqlite` (Windows) or `touch database/database.sqlite` (macOS/Linux)
3) `composer install`
4) `php artisan key:generate`
5) `npm install`
6) `php artisan migrate --seed`
7) `php artisan queue:table && php artisan migrate`
8) `npm run dev` (or `npm run build`)
9) `php artisan serve`
10) In another terminal: `php artisan queue:work`

## Assumptions & Trade-offs
- Uses SQLite for simple local setup; switch DB in `.env` as needed.
- If `OPENAI_CLASSIFY_ENABLED=false`, classifier returns a random category + dummy explanation/confidence (as required).
