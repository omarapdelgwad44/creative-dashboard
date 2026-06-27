# Creative Dashboard

A Laravel + Livewire admin dashboard with customizable theme, brand identity, products, brands, users, roles, and FAQs management. Supports Arabic/English (RTL/LTR).

## Features

- Dynamic theme colors, fonts, and animated backgrounds
- General & appearance settings (logo, favicon, brand icon fallback)
- Products with multi-image upload and primary image selection
- Brands, users, roles, and FAQs management
- User profile with avatar upload
- Dark/light mode

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL / SQLite

## Installation

```bash
git clone https://github.com/YOUR_USERNAME/creative-dashboard.git
cd creative-dashboard

composer install
cp .env.example .env
php artisan key:generate

# Configure DB in .env, then:
php artisan migrate
php artisan db:seed   # if seeders exist

npm install
npm run build

php artisan storage:link
php artisan serve
```

Visit `http://localhost:8000`.

## Environment

Copy `.env.example` to `.env` and set:

- `APP_URL`
- Database credentials
- `FILESYSTEM_DISK=public`

Never commit your `.env` file.

## License

MIT
