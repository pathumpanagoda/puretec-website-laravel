# Puretec Website (Laravel 11)

This is the Laravel 11 conversion of the Puretec PHP corporate website and admin portal.

## Setup Instructions

1. **Install Composer dependencies**
   ```bash
   cd puretec-laravel
   composer install
   ```

2. **Configure Environment**
   Copy `.env.example` to `.env` if needed (already created) and generate an application key:
   ```bash
   php artisan key:generate
   ```

   Update database and admin credentials in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bellgepo_puretec
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_USERNAME=admin
   ADMIN_PASSWORD=puretec2024
   ```

3. **Database Setup**
   - **Option A (Fresh database with migrations & seed data):**
     ```bash
     php artisan migrate --seed
     ```
   - **Option B (Existing `bellgepo_puretec.sql` database):**
     Import `../bellgepo_puretec.sql` into MySQL and point `DB_DATABASE=bellgepo_puretec` in `.env`. All table and column names match the original schema.

4. **Run the Development Server**
   ```bash
   php artisan serve
   ```
   - Public site: `http://127.0.0.1:8000`
   - Admin portal: `http://127.0.0.1:8000/admin/login`
