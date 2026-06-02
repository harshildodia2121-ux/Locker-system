# Raslocks

Raslocks is a Laravel web application for managing locks and allocating access
codes to customers.

The application lets an administrator store lock details, upload code lists,
assign an unused code for a selected date range, keep allocation history, and
send the allocated code by email.

## Features

- Manage locks from the Backpack admin panel.
- Store lock details such as serial number, master code, initial code, provider,
  location, and notes.
- Upload lock codes from CSV files.
- Allocate available lock codes to a customer.
- Track allocation and expiration dates.
- Store customer name, email, allocated code, and transaction history.
- Send allocated lock code details by email.
- View lock details, current codes, and previous allocations.

## Tech Stack

- PHP 8.1+
- Laravel 10
- Backpack CRUD
- Blade templates
- jQuery
- Vite
- MySQL or another Laravel-supported database

## Important Files

- `routes/web.php` - Web routes for the public form, lock fetching, allocation,
  and email actions.
- `app/Http/Controllers/Admin/LockCrudController.php` - Main controller for lock
  administration, CSV upload, code allocation, and email sending.
- `app/Models/Lock.php` - Model for the `locks` table.
- `app/Models/codes.php` - Model for the `code` table.
- `app/Models/transactions.php` - Model for the `transactions` table.
- `resources/views/raslockform.blade.php` - Public lock allocation form.
- `resources/views/lock/lock-info.blade.php` - Admin lock detail and allocation
  screen.
- `resources/views/mail.blade.php` - Email template for sending allocated code
  details.

## Database Notes

The repository contains the default Laravel migrations, but the custom tables
used by the application are:

- `locks`
- `code`
- `transactions`

If you are setting up the project on a new machine, make sure these tables exist
in the configured database. They may need to be imported from an existing SQL
dump or recreated with new migrations.

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database and mail settings.

Then run:

```bash
php artisan migrate
npm run build
php artisan serve
```

For local frontend development, you can also run:

```bash
npm run dev
```

## Usage

- Visit `/lockform` to use the public lock allocation form.
- Visit the Backpack admin panel to manage locks.
- Use the lock detail screen to upload CSV code files and review allocation
  history.

## CSV Upload

The CSV upload flow expects a code file for a selected lock. The controller
checks for a `current_code` column and stores imported code values in the `code`
table.

## Email

The application uses Laravel Mail to send allocation details to a customer. Make
sure the mail settings in `.env` are configured before using the email feature.

