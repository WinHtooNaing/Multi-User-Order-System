# Multi-User Order & Inventory System

## Description

A simple multi-user order system built with Laravel API and Vue 3 (Tailwind CSS).
Users can login, browse products, add to cart, and place orders.

## Features

- 🔐 **Authentication**
- User Login (Laravel Sanctum)
- Logout
- 🛍️**Products** - Fetch product list from API
- 🛒 **Cart System** - Add to cart
- 📦 **Orders**
- Place order from cart
- Store order in database
- View order history

## Installation

### Backend API (Laravel)
```bash
composer install
cp .env.example .env 
php artisan key:generate
php artisan migrate --seed
php artisan serve

```
### Frontend (Vue)
```bash
npm install
npm run dev
```
**Made with ❤️ by [Win Htoo Naing](https://github.com/winhtoonaing)**

