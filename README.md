# Personal Portfolio with Admin Dashboard

IT 110 Web Systems and Technologies Final Project by Bert Denzel G. Elegino

Built with the Laravel Vue Starter Kit, Inertia, Vue, and FormKit.

## Database
SQLite, stored in `database/database.sqlite`.

## Setup and Run
Requirements: PHP 8.3+, Composer, Node.js

```
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

If asked to create the SQLite database, answer yes.
Open http://localhost:8000

## Demo Accounts
`php artisan migrate --seed` creates these accounts:

| Role | Email | Password |
|---|---|---|
| Owner | owner@example.com | password |
| Non-owner | visitor@example.com | password |

## Screenshots
![Portfolio](screenshots/portfolio.png)
![Dashboard](screenshots/dashboard.png)
![Validation](screenshots/validation.png)
![Forbidden](screenshots/forbidden.png)

## Browser Checks
- Add, edit, delete: changes appear on the portfolio after refresh
- Blank title: shows a validation message and saves nothing
- Signed-out visitor: redirected to sign in
- Non-owner: 403 Forbidden on /projects
- Layout: usable at phone and desktop widths