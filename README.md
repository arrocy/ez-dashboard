# Arrocy EZ Dashboard

Arrocy EZ Dashboard is a Laravel admin panel with a modular plugin structure. The core dashboard manages users and settings, while Arrocy plugins provide product-specific capabilities.

## Demo Site
[Visit the demo site](https://wa.arrocy.com)
- Create a new user account then login to explore the dashboard and its features. The demo site is reset daily, so any changes you make will be lost.

## Features

- Authentication, registration, password reset, and email verification
- User and administrator management
- Application settings and file management
- Modular plugins, maintained as Composer packages:
  - **Adminer** (`arrocy/ez-adminer`)
  - **AI Bot** (`arrocy/ez-ai-bot`)
  - **File Manager** (`arrocy/ez-file-manager`)
  - **Phonebook** (`arrocy/ez-phonebook`)
  - **Templates** (`arrocy/ez-template`)
  - **WhatsApp** (`arrocy/ez-whatsapp`)
  - **SaaS** (Paid Plugin)
  - **Tenancy** (Paid Plugin)

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- A supported database (SQLite is the default; MySQL is also configured)

## Installation

There is no browser-based installer. Configure the application and database from the command line.

1. Create your local environment file:

   ```sh
   cp .env.example .env
   ```

2. Edit `.env` and set `APP_NAME`, `APP_URL`, and your database connection. The default SQLite connection uses `database/database.sqlite`; leave `DB_DATABASE` unset to use that path. If using MySQL, create the database before continuing and enter its connection details.

3. Install dependencies, generate the application key, and migrate the database (frontend assets are pre-built):

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

   If you want to rebuild the frontend assets, make sure you have NodeJS installed. Rebuild with:

   ```sh
   rm -rf node_modules package-lock.json
   npm cache clean --force
   npm install
   npm run build
   ```

4. Seed countries, default settings, and the initial administrator:

   ```sh
   php artisan db:seed
   ```

   Default administrator credentials are `admin@test.com` and `password`.
   Review `database/seeders/AdminSeeder.php` and replace its development credentials before seeding a production database. Do not publish or reuse development credentials.

5. Configure `MAIL_*` values in `.env` if the application needs to send email. The example file leaves mail credentials blank.

## Free Plugin/Addon Installation

Add repositories for WhatsApp Gateway plugins (included: whatsapp, ai-bot, phonebook, template) with Composer:

```sh
composer config repositories.ez-whatsapp vcs https://github.com/arrocy/ez-whatsapp
```

Install plugins with Composer:

```sh
composer require arrocy/ez-whatsapp:dev-main
```

Migrate the database for the plugins:

```sh
php artisan migrate
```

## Paid Plugin/Addon Installation

- SaaS: Accept payments from customers for using ez-whatsapp platform. Included Payment Gateways: MercadoPago, Midtrans (Indonesia), PayPal, NowPayments (crypto currencies), Razorpay, Stripe.

- Tenancy: Manage multiple tenants from one installation with Arrocy EZ Tenancy. Each tenant has its own database and can be managed independently.

[Please contact via WhatsApp](https://wa.me/6285176812825)

## Create new Arrocy Plugin/Addon

```sh
php artisan arrocy:plugin plugin-name
```

## Project structure

| Path | Contents |
| --- | --- |
| `app/` | Core Laravel application code |
| `database/` | Migrations, factories, and seeders |
| `resources/` | Blade views, CSS, and JavaScript |
| `routes/` | Web, API, and console routes |

## Configuration

After installed, login with the default administrator credentials (`admin@test.com` and `password`). Menu Settings, change the default configuration values as needed.

Keep deployment-specific values in `.env`, including database credentials, mail settings, OAuth credentials, and `APP_KEY`. Do not commit `.env` or production secrets. For production, set `APP_ENV=production` and `APP_DEBUG=false`. After changing environment values on a deployed application, refresh Laravel's cached configuration with `php artisan optimize:clear`.
