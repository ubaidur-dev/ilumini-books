# Ilumini Books

A storefront for personalized, illustrated children's books, with a multi-vendor marketplace layer underneath. Shoppers browse the catalogue, personalize a story for their child and save custom characters, then sign in to check out, track orders and come back to reuse a saved character.

## What it does

- **Storefront**: home, how it works, our books, pricing and vendors pages, each built from CMS page sections so admins can change copy, images and layout without touching code.
- **Personalize flow**: a guided, multi-step process: name the child, upload a photo, generate an illustrated character, then write a dedication message before adding the book to the cart.
- **Checkout**: cart, shipping and payment details, and a Stripe-backed checkout that ends in an order confirmation.
- **Accounts**: registration and login, a "My Characters" page for reusing a saved character, "My Orders" for order history, and account/profile settings.
- **Multi-vendor marketplace**: vendors get subscription packages, commission rates and payout records; every order carries a vendor and a full order-status history; shipping and tax rates are configurable down to country, state and city.
- **Admin panel**: role and permission gated (Spatie Permission), covering the CMS page builder, products, orders and order status, vendors, a media library, activity logs, and bulk data import/export jobs with their own progress log.

## Tech Stack

- **Backend:** PHP 8.2, Laravel 12, Blade
- **Billing:** Stripe (`stripe/stripe-php`), cart handling via `darryldecode/cart`
- **Permissions & media:** `spatie/laravel-permission`, `spatie/laravel-medialibrary`
- **Auth:** Laravel Sanctum
- **Data import/export:** `maatwebsite/excel`
- **Database:** MySQL

## Running it locally

```bash
composer install
php artisan key:generate
```

Set your database and Stripe credentials in `.env`, then:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Project structure

- `app/Http/Controllers/Front/`: public storefront, personalize flow, cart and checkout
- `app/Http/Controllers/Admin/`: admin panel, CMS, products, orders, vendors, users, roles, data management
- `resources/views/front/`: storefront templates
- `resources/views/admin/`: admin panel templates
- `database/migrations/`, `database/seeders/`: schema and seed data, including the CMS page sections

## Status

Client project, currently in progress.
