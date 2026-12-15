# CIRMS: Campus Issue Reporter and Management System

A web application for reporting, tracking and resolving campus issues.
Built with Laravel 13, MySQL, Bootstrap 5 and Blade.

## Roles
| Role | What they do |
|---|---|
| **Reporter** | Registers (email verification), submits reports with photos, tracks status, comments, gives feedback and can request a reopen |
| **Maintenance staff** | Registers and waits for admin approval, then works assigned tasks: acknowledge, update status, add notes and photos, resolve |
| **Administrator** | Approves staff, manages users, categories and locations, reviews and assigns reports, sets SLA hours, views logs, recurring issues and exports |

## Features
- Role-based access, staff approval, account activation and deactivation
- Report form with building / floor / room dropdowns and camera or gallery photo upload
- Tracking numbers, full status history, SLA deadlines and overdue detection
- Duplicate report detection (warns, never blocks)
- Optional anonymous reporting (admin switch; admins can always see the identity)
- In-app notifications, comments (with internal notes) and reporter feedback
- Dashboards for each role, recurring-issue statistics, activity log
- Exports: CSV download and a printable page (Save as PDF from the browser)
- Responsive layout: sidebar on desktop, slide-in menu on phones
- (Supposed to be the first option for mapping design) Campus map of buildings with open and overdue report counts (OpenStreetMap, needs internet) 
- Campus map: the SPAMAST campus picture with a pin per building (open and overdue counts). Administrators can place pins and upload an updated map

## Requirements
- PHP 8.3 or newer with the extensions: curl, fileinfo, mbstring, openssl, pdo_mysql, zip, intl, bcmath
- Composer 2
- MySQL 8
- Node.js 20 or newer with npm

## Installation
```bash
git clone https://github.com/Illumi-zold/CIRMS.git
cd CIRMS
composer install
npm install
npm run build
copy .env.example .env        # on macOS / Linux: cp .env.example .env
php artisan key:generate
```

Create the database and a user (MySQL):
```sql
CREATE DATABASE cirms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'cirms_user'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON cirms_db.* TO 'cirms_user'@'localhost';
FLUSH PRIVILEGES;
```
If you use a different user or password, change `DB_USERNAME` and `DB_PASSWORD` in `.env`.

Then:
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan cirms:create-admin
php artisan serve
```
Open http://localhost:8000. Always use `localhost`, because verification links are signed for `APP_URL`.

`php artisan db:seed` creates the three roles, the default categories, placeholder SLA hours
(editable under **Settings**) and the settings. `php artisan cirms:create-admin` asks for the first
administrator's name, email and password. Administrators cannot register publicly.

## Demo accounts (for reviewers)
After the installation steps, load ready-made accounts and a sample building with:
```bash
php artisan db:seed --class=DemoSeeder
```
| Role | Email | Password |
|---|---|---|
| Administrator | admin@gmail.com | admin12345 |
| Maintenance staff | staff@gmail.com | staff12345 |
| Reporter | reporter@gmail.com | reporter12345 |

These are demo accounts for local testing only. The seeder refuses to run when `APP_ENV=production`.
You can then skip `php artisan cirms:create-admin` and the manual approval and verification steps.

## Trying it out
0. Load the 28 SPAMAST buildings and their map pins: `php artisan db:seed --class=SpamastBuildingsSeeder`
1. Sign in as the administrator. Add a **Building**, a **Floor** and a **Room** under **Locations**.
2. Register a reporter at `/register`, and staff at `/register/staff` (linked from the login page).
3. Approve the staff account under **Staff Approvals**.
4. **Email:** the application uses `MAIL_MAILER=log`, so verification emails are written to
   `storage/logs/laravel.log` and not sent. To verify a reporter during testing, open the link from the log
   (replace `=3D` with `=`), or run:
   ```sql
   UPDATE users SET email_verified_at = NOW() WHERE email = 'reporter@example.com';
   ```
   For real email, set the `MAIL_*` values in `.env` to a real SMTP account.
5. As the reporter, submit a report. As the admin, assign it. As staff, work and resolve it.
   As the reporter, give feedback.

## Not yet implemented
- QR code location identification (planned)
- PDF and Excel file exports (CSV and a print-to-PDF page are provided instead)
- Real-time updates (notifications refresh when a page loads)

## Security notes
- Passwords are hashed, forms are CSRF-protected and input is validated
- Role and ownership checks on every protected route; other users' reports return 404
- Photos are checked for type and size, and stored outside the database
- Approval fields and roles cannot be set from any form
