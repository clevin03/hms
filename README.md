
# Hospital Management System (HMS)

This project is a Laravel application for managing hospital users and roles. It uses MySQL for the database, Vite for frontend assets, and Laravel's Blade templates.

## Prerequisites

Install the following before setup:

- PHP 8.3 or newer
- Composer
- Node.js and npm
- MySQL or MariaDB
- PHP PDO MySQL extension

Verify the tools are available:

```powershell
php --version
composer --version
node --version
npm --version
```

## Setup

Open PowerShell in the project directory:

```powershell
cd D:\SLT_Project\hms
```

1. Install the PHP dependencies:

   ```powershell
   composer install
   ```

2. Create the local environment file:

   ```powershell
   Copy-Item .env.example .env
   ```

   Skip this command if `.env` already exists.

3. Generate the Laravel application key:

   ```powershell
   php artisan key:generate
   ```

4. Create the MySQL database. Using a MySQL client or MySQL Workbench, run:

   ```powershell
   mysql -u root -p -e "CREATE DATABASE hmsDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

   Then update these values in `.env` to match your MySQL server:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hmsDB
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Run the migrations and seed the default roles and administrator account:

   ```powershell
   php artisan migrate --seed
   ```

6. Install and build the frontend dependencies:

   ```powershell
   npm install
   npm run build
   ```

For a quick setup that performs dependency installation, environment setup, migrations, and asset build, you can run:

```powershell
composer run setup
```

Then run the seeder separately:

```powershell
php artisan db:seed
```

## Running the application

Start the Laravel and Vite development servers with:

```powershell
composer run dev
```

Then open the application at `http://localhost:8000`.

To run the servers in separate terminals instead:

```powershell
# Terminal 1
php artisan serve
```

```powershell
# Terminal 2
npm run dev
```

The default administrator account created by `DatabaseSeeder` is:

- Username: `admin`
- Password: `admin123`
- Email: `admin@gmail.com`

## Running tests

Run the test suite with:

```powershell
composer test
```
