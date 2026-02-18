# AgencyCRM (Laravel)

Single-tenant **Agency CRM + Client Portal** built with Laravel.

Author: **Harmonika Tech**

## Features (MVP)

- Admin panel (custom UI)
  - Clients, projects, tasks
  - Kanban board for tasks
  - Invoices + line items + payments (USD)
  - Invoice PDF export
  - Proposals + portal accept/decline
  - Proposal PDF export
  - Convert proposal -> invoice
  - Recurring invoices (templates + run-now)
  - Time entries
  - Expenses + receipt uploads (private storage)
  - Deliverables + file uploads + client approval/rejection
  - Deliverable file versioning + preview (image/pdf)
  - Tickets + messages + attachments (private downloads)
  - Ticket SLA badge (based on priority + last reply)
  - Internal comments (admin/staff)
  - Activity log
  - Settings (company info, numbering, defaults)
- Client portal
  - Projects + tasks
  - Invoices
  - Invoice PDF export
  - Proposals (accept/decline)
  - Proposal PDF export
  - Tickets
  - Deliverables (download + approve/reject)
- Multiple portal users per client + per-module permissions
- Email notifications (proposal sent, invoice sent, ticket replies)
- Currency: **USD** (stored as cents in DB)
- Demo seed data (admin, staff, client accounts)

## Requirements

- PHP 8.2+
- Composer
- Node.js + npm
- A database (MySQL 8.0+ recommended; SQLite is supported for local development)

## Install (Local)

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure MySQL in .env (recommended), then:
php artisan migrate --seed

# Or for a quick local run with SQLite:
# - set DB_CONNECTION=sqlite
# - remove DB_DATABASE or set DB_DATABASE=database/database.sqlite
# - then run: php artisan migrate --seed
npm install
npm run build
php artisan serve --host='[::]' --port=3000
```

Open: `http://localhost:3000`

## MySQL Schema File

If you prefer importing a schema (for example via phpMyAdmin), use:

- `database/mysql/schema.sql`

## Demo Accounts

- Admin (Panel: `/admin`)
  - Email: `admin@demo.test`
  - Password: `password`
- Staff (Panel: `/admin`)
  - Email: `staff@demo.test`
  - Password: `password`
- Client (Portal: `/portal`)
  - Email: `client@demo.test`
  - Password: `password`
- Client (Limited Permissions)
  - Email: `limited@demo.test`
  - Password: `password`

## Demo Mode (Live Preview)

Enable one-click demo login and safety rails:

```bash
DEMO_MODE=true
DEMO_AUTO_LOGIN=true
DEMO_BLOCK_DELETE=true
DEMO_BLOCK_UPLOADS=true
```

One-click demo login URLs:

- `/demo-login/admin`
- `/demo-login/staff`
- `/demo-login/client`
- `/demo-login/limited`

## Notes

- Public registration is disabled (Envato-friendly default).
- Default mailer is `log` (see `.env`). Notification emails are written to `storage/logs/laravel.log`.

## Dev

Run everything (server on port 3000 + Vite + queue listener):

```bash
composer run dev
```
