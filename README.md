# Lunara - Premium E-Commerce Platform

A production-quality enterprise-level e-commerce showcase platform built with Laravel 13.

## Features

- **Product Catalog** - Full product management with categories, brands, variants
- **Shopping Cart** - Guest + authenticated cart with persistent storage
- **Checkout** - Multi-step checkout with address management
- **Payment Gateways** - Stripe, PayPal, Cash on Delivery
- **Admin Panel** - Dashboard, products, orders, customers, reports
- **REST API** - Sanctum-authenticated API for mobile app support

## Tech Stack

- **Backend**: Laravel 13
- **Database**: PostgreSQL
- **Frontend**: Blade + Alpine.js + HTMX + Tailwind CSS
- **Authentication**: Laravel Breeze
- **Payments**: Stripe SDK + PayPal
- **API**: Laravel Sanctum

## Installation

```bash
# Clone repository
git clone https://github.com/theUsamaHub/lunara-ecommerce.git
cd lunara-ecommerce

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Configure database in .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=lunara
DB_USERNAME=postgres
DB_PASSWORD=your_password

# Run migrations and seed
php artisan migrate
php artisan db:seed

# Build assets
npm run build

# Start server
php artisan serve
```

## Default Credentials

- **Admin**: admin@lunara.com / password
- **Customer**: john@example.com / password

## License

MIT License
