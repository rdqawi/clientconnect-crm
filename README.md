# ClientConnect CRM

A customer relationship management (CRM) web application built with **Laravel 13**. Businesses can use it to manage customers, log interactions, handle support tickets, and generate reports, with role-based access for admins, sales staff, and support staff.

## Features

| Module | What it does |
|---|---|
| **Authentication** | Registration, login, logout and password reset (Laravel Livewire starter kit) |
| **Customers** | Create, view, edit and delete customers (name, email, ID number, phone, address, notes), with live search and validation |
| **Interactions** | Log emails, phone calls and meetings per customer, with optional follow-up dates, overdue highlighting and "mark done" |
| **Helpdesk tickets** | Create, edit, assign and track tickets with status (open, in progress, resolved, closed) and priority (low, medium, high) |
| **Search and filters** | Search customers by name, email or phone. Search tickets by title or customer name, and filter by status, priority and assignee |
| **Reports** | Customer and ticket reports, filtered by date range, status and priority, with a live preview and export to **CSV** and **PDF** |
| **Dashboard** | Total customers, active tickets, pending and overdue follow-ups, high-priority tickets, Chart.js charts and recent activity |
| **Roles and permissions** | Admin, User and Support roles, enforced on the server with Laravel Gates |

## Tech stack

- **Backend:** Laravel 13, PHP 8.3
- **Database:** MySQL 8 (Eloquent ORM and migrations)
- **Frontend:** Livewire, Tailwind CSS 4 and Flux UI components (from the Laravel Livewire starter kit)
- **Charts:** Chart.js
- **CSV export:** [Laravel Excel](https://laravel-excel.com) (`maatwebsite/excel`)
- **PDF export:** [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf) (`barryvdh/laravel-dompdf`)
- **Build tool:** Vite
- **Version control:** Git and GitHub, with GitHub Actions running the test suite on every push

## Requirements

- PHP 8.3 or newer, with the **zip**, **gd**, **pdo_mysql** and **mbstring** extensions enabled
- Composer 2
- Node.js 20 or newer, and npm
- MySQL 8

On Windows, [Laragon](https://laragon.org) provides PHP, Composer and MySQL in one install.

## Installation

```bash
# 1. Clone the repository
git clone https://github.com/rdqawi/clientconnect-crm.git
cd clientconnect-crm

# 2. Install PHP and JavaScript dependencies
composer install
npm install

# 3. Create the environment file and app key
cp .env.example .env        # On Windows Command Prompt: copy .env.example .env
php artisan key:generate
```

**4. Create the database** in MySQL:

```sql
CREATE DATABASE clientconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Check the `DB_*` values in `.env` match your MySQL login (by default, user `root` with an empty password).

```bash
# 5. Create the tables and the demo accounts
php artisan migrate --seed

# 6. Start the app (web server, Vite and queue worker together)
composer run dev
```

Open **http://localhost:8000**.

To run without the Vite dev server, build the assets once with `npm run build`, then run `php artisan serve`.

## Demo accounts

`php artisan migrate --seed` creates one account per role. All passwords are `password`.

| Role | Email | Password |
|---|---|---|
| Admin | admin@clientconnect.test | password |
| User | user@clientconnect.test | password |
| Support | support@clientconnect.test | password |

New users who register through the sign-up page get the **User** role. An admin can change roles on the **Users** page.

## Roles and permissions

| Feature | Admin | User | Support |
|---|---|---|---|
| Dashboard | ✅ | ✅ | ✅ |
| Customers | Full access | Add and edit | View only |
| Customer ID number (sensitive) | Visible | Masked (`****5678`) | Masked |
| Interactions | Full access | Full access | View only |
| Tickets | Full access | Create and view | Full access (edit, assign, status, delete) |
| Reports | ✅ | ❌ | ❌ |
| User management | ✅ | ❌ | ❌ |

Permissions are defined as Gates in `app/Providers/AppServiceProvider.php` and checked in two places:

- **On the server:** `Gate::authorize()` in each Livewire action, and `can:` middleware on the Reports and Users routes. A blocked action returns **403 Forbidden**.
- **In the interface:** `@can` in Blade templates hides buttons and links the user can't use.

The `role` column isn't mass-assignable, so users can't give themselves a role through the registration form. Admins can't change their own role or delete their own account, so the system can't be left without an admin.

## How to use

1. **Customers:** click **Add customer**, fill in the form and save. Use the search box to find customers. **History** opens that customer's interactions.
2. **Interactions:** click **Log interaction**, choose the customer, type (email, phone call or meeting), date and notes. Add a follow-up date to have it appear on the dashboard. Overdue follow-ups show in red. Click **Mark done** once handled.
3. **Tickets:** click **New ticket**, choose the customer and enter a title, description and priority. Admins and support staff can assign tickets and update their status. Use the filters to find tickets by status, priority or assignee.
4. **Reports** (admin): choose Customers or Tickets, set the filters, check the preview, then click **Download CSV** or **Download PDF**.
5. **Users** (admin): change a user's role from the dropdown, or delete a user. Their assigned tickets become unassigned.

## Library setup notes

### Laravel Excel (CSV export)

```bash
composer require "maatwebsite/excel:^3.1"
```

- Needs the PHP **zip** extension. In Laragon, enable it under **PHP > Extensions > zip**. Otherwise, uncomment `extension=zip` in `php.ini`.
- On Windows Command Prompt, keep the quotes around `"maatwebsite/excel:^3.1"`. Without them, `cmd` removes the `^`.
- Export classes are in `app/Exports` (`CustomersExport`, `TicketsExport`). Each defines the filtered query, the headings and the row format. The preview, CSV and PDF all reuse the same query.

### Laravel DomPDF (PDF export)

```bash
composer require barryvdh/laravel-dompdf
```

- PDF templates are in `resources/views/reports`. They use plain CSS, because DomPDF doesn't support Tailwind.
- Reports are generated on A4 landscape paper.

### Chart.js (dashboard charts)

```bash
npm install chart.js
```

- Loaded in `resources/js/app.js`. Any `<canvas data-chart="...">` element is drawn as a chart, including after Livewire page navigation.
- Chart data is prepared in `app/Livewire/Dashboard.php`.

## Project structure

```
app/
├── Exports/                 # Laravel Excel export classes (CSV and report queries)
├── Livewire/
│   ├── Dashboard.php        # Dashboard metrics and chart data
│   ├── Customers/Index.php  # Customer CRUD and search
│   ├── Interactions/Index.php
│   ├── Tickets/Index.php
│   ├── Reports/Index.php    # Report filters, preview, CSV and PDF download
│   └── Users/Index.php      # User and role management (admin)
├── Models/                  # Customer, Interaction, Ticket, User and their relationships
└── Providers/
    └── AppServiceProvider.php  # Role-based Gates
database/
├── migrations/              # Table definitions
└── seeders/                 # Demo accounts
resources/views/
├── livewire/                # Livewire component views
├── reports/                 # PDF templates
└── *.blade.php              # Page wrappers (customers, tickets, ...)
routes/web.php               # Routes and route-level permissions
```

## Database design

- **customers:** name, unique email, unique ID number, phone, address, notes
- **interactions:** `customer_id` (foreign key), `user_id` (who logged it), type, date and time, notes, follow-up date, follow-up done
- **tickets:** `customer_id` (foreign key), `assigned_to` and `created_by` (foreign keys to users), title, description, status, priority, created date and time
- **users:** the standard Laravel users table, plus `role`

Deleting a customer also deletes their interactions and tickets. Deleting a user keeps their records but sets the user fields to empty (tickets become "Unassigned").

## Running tests

```bash
php artisan test
```

GitHub Actions runs the same tests on every push to `main`.

## Notes

- The app timezone is `Asia/Kuala_Lumpur`. Change `APP_TIMEZONE` in `.env` if needed.
- During development, emails such as password reset links are written to `storage/logs/laravel.log` (`MAIL_MAILER=log`) instead of being sent.