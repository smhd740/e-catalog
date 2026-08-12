# 🛒 E-Catalog (E-Commerce Mini Project)

A feature-rich e-commerce web application built with **Laravel** and **Blade**, designed to manage products, categories, brands, tags, and users efficiently.

## 🚀 Features

- **User Roles & Authentication:** Supports multiple user types (`Admin` and `Customer`).
- **Product Management:** Full CRUD operations for products, including categorization, branding, tagging, and multiple product images.
- **Advanced Features:** 
  - Soft Deletes for products and brands to prevent accidental data loss.
  - Slugs support for clean URLs.
- **Responsive UI:** Styled using Tailwind CSS & Bootstrap for a clean and modern user experience.
- **Database:** Powered by SQLite for lightweight and fast local data handling.

## 🛠️ Tech Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Templates, Tailwind CSS, Bootstrap
- **Database:** SQLite, Eloquent ORM
- **Version Control:** Git & GitHub

## ⚙️ Getting Started

1. Clone the repository:
   ```bash
   git clone [https://github.com/smhd740/e-catalog.git](https://github.com/smhd740/e-catalog.git)


1. Install dependencies:

composer install
npm install && npm run dev

2. Configure environment file:

cp .env.example .env
php artisan key:generate

3. Run migrations and seeders:

php artisan migrate --seed

4. Serve the application:

php artisan serve