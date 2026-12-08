# TaskFlow — Laravel 11 + MySQL + Bootstrap 5 Export

This folder contains the complete standalone **PHP / Laravel / MySQL / Bootstrap 5 / HTML / CSS / Vanilla JS** source code for **TaskFlow**, ready to run on your own localhost.

## Prerequisites
- PHP >= 8.2
- Composer
- MySQL 8.0+ (or MariaDB 10.6+)

## Local Setup Instructions

1. **Create a fresh Laravel skeleton (or copy these files into a Laravel 11 project):**
   ```bash
   composer create-project laravel/laravel taskflow-local
   cd taskflow-local
   ```
   Copy all folders and files from `laravel-export/` (`app/`, `database/`, `public/`, `resources/`, `routes/`, `.env.example`) into `taskflow-local/`, overwriting matching files.

2. **Create a MySQL database:**
   ```sql
   CREATE DATABASE taskflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local MySQL credentials.

4. **Run MySQL migrations and starter seed data:**
   ```bash
   php artisan migrate --seed
   ```

5. **Start the local development server:**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

6. **Register your Admin account:**
   Click **Register** and create your account. The **first user registered** automatically receives the `admin` role with full access to the Admin Console, while subsequent registrations default to `member` (and can be promoted by an Admin).
