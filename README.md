# D-Booking: Band Booking

A website for viewing the D-MILLENNIALS band, sending event booking requests, checking booking status, and managing requests as an administrator. Built with Laravel 13, PHP, Blade, and Vite.

## Features

- Public band profile with photos, event options, starting price, and booking form
- Booking requests with event date, venue, guest count, contact details, and offer notes
- Booking status lookup by email
- Signed confirmation links for viewing a booking; signed receipt links appear after confirmation
- Admin login and a booking desk for confirming or declining requests
- SQLite configured by default for local development

## Requirements

- PHP 8.3 or newer with the extensions required by Laravel, including pdo_sqlite
- Composer 2
- Node.js 20 or newer with npm

## Installation

Clone the repository and install the dependencies:

~~~bash
git clone https://github.com/jsanghen-13/D_booking.git
cd D_booking
composer install
npm install
npm run build
~~~

Create the local environment file and SQLite database:

~~~powershell
Copy-Item .env.example .env
New-Item -ItemType File -Force database/database.sqlite
~~~

Generate the application key, run migrations and seed the band profile:

~~~bash
php artisan key:generate
php artisan migrate --seed
~~~

Create the administrator account:

~~~bash
php artisan cirms:create-admin
~~~

The command asks for the administrator name, login name, and password. Public registration is disabled.

## Run locally

Start the Laravel server:

~~~bash
php artisan serve
~~~

Open <http://localhost:8000>. For frontend development with live asset updates, run this in a second terminal:

~~~bash
npm run dev
~~~

## Using the site

- Visitors can browse the band profile and submit a booking request from the home page.
- Visitors can open **Booking status** and enter the email used for their booking.
- Administrators can sign in at /login and manage requests at /manage/bookings.
- Administrators can confirm or decline a request. Confirmed requests have a receipt link on their signed booking page.

## Booking options

The booking form offers full band, local full band, bar set, and acoustic set options. Customers can include a proposed budget or other offer details with their request. Final arrangements are handled by the band.

## Environment and data

The default .env.example uses SQLite at database/database.sqlite, file-based sessions and cache, and the log mailer. The SQLite database is local and should not be committed. .env contains local settings and must remain private.

For email delivery outside local development, configure the MAIL_* values in .env. Until then, Laravel writes mail messages to storage/logs/laravel.log.

## Security notes

- Booking submissions are validated and protected by Laravel's CSRF middleware.
- Status searches are rate-limited.
- Customer booking pages and receipts use temporary signed URLs.
- The booking management routes require an active administrator account.
