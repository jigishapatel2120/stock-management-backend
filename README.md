# Stock Management Backend

## Tech Stack

- Laravel
- Passport Authentication
- MySQL
- REST API

## Installation

Clone project:

```bash
git clone https://github.com/jigishapatel2120/stock-management-backend.git
```

Move to project:

```bash
cd stock-management-backend
```

Install dependencies:

```bash
composer install
```

Create environment:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

Setup database:

Update .env

```env
DB_DATABASE=stock_management
DB_USERNAME=root
DB_PASSWORD=
```

Run:

```bash
php artisan migrate --seed
php artisan passport:install
php artisan serve
```

Backend URL:

http://localhost:8000

## Test Credentials

Email: test@example.com

Password: password123
