# Nexatech — Technology Storefront & Technician Service Platform

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla_ES6+-F7DF1E?logo=javascript&logoColor=black)

## Application Description

**Nexatech** is an integrated web-based technology e-commerce storefront and on-demand technician service booking platform built with native PHP and MySQL. Designed as a one-stop solution for both home and business users, Nexatech enables customers to browse and purchase hardware devices and accessories, discover the best products within their budget using **Nexsearch**, read and submit verified product reviews, and schedule certified technicians for on-site device repair and installation.

For store operators, Nexatech provides a dedicated **Admin Panel** to monitor sales and service metrics in real time, manage product and category catalogs (CRUD), process customer orders, coordinate technician assignments and booking schedules, and review customer purchase histories. Both the public storefront and the administrative dashboard feature responsive layouts, persistent **Dark / Light Mode**, and instant **Indonesian / English (ID/EN)** bilingual switching.

---

## Key Features

### 1. Public Storefront & Product Discovery
- **Interactive Homepage (`mainpage.php`)**: Displays a hero banner, 6 product categories with dynamically mapped brand pills, featured product cards with stock badges and star ratings, and instant keyword search (`?q=`).
- **Category & Brand Catalog (`pages/categories/index.php`)**: Browse products across 6 categories (*Laptop*, *Handphone*, *Tab*, *Smartwatch*, *Audio*, and *Accessories*) and filter items dynamically by associated brands via shareable URL query parameters.
- **Nexsearch — Smart Budget Recommendation (`views/recommendations.php`)**: Recommends products tailored to a user's maximum budget and preferred category, highlighting the top-value match alongside up to 6 alternatives (or suggesting the most affordable option if no products fit the budget).
- **Product Detail, Ratings & Reviews (`views/products/laptop.php`)**: Presents product imagery, brand and category metadata, pricing, stock status, aggregate rating summary, customer review feed, and an interactive 1–5 star rating and review submission form for logged-in users.

### 2. On-Demand Technician Service Booking
- **Technician Booking Portal (`pages/technician/index.php`)**: Allows customers to inspect available verified technicians (specialty, rating, experience, and photo), choose repair or installation services with transparent base pricing, schedule visit dates and times, describe device issues, and generate unique booking references (`BK-...`).

### 3. Shopping Cart & Checkout Flow
- **Unified Shopping Cart (`views/cart.php`)**: Supports combining physical technology products and technician services in a single cart with quantity adjustments, item removal, and automatic subtotal calculation.
- **Checkout & Payment Confirmation (`views/checkout.php`, `views/payment_success.php`)**: Summarizes cart items, validates payment method selection and totals on both client and server sides, clears completed carts, and generates an order confirmation receipt (`TH-...`).

### 4. Authentication & User Account Management
- **Role-Based Authentication**: Supports `admin`, `user`, and `tech` roles with dedicated customer login/registration pages (`views/auth/login.php`, `views/auth/register.php`) and an administrator login portal (`views/admin/login.php`).
- **Customer Profile Management (`views/profile.php`)**: Enables authenticated users to view their account summary and update their full name, email address, phone number, and password.

### 5. Admin Dashboard & Back-Office Operations
- **Analytics Dashboard (`views/admin/dashboard.php`)**: Summarizes total and daily orders, monthly revenue, active vs. total technicians, registered customers, top-selling products, popular services, and recent transactions.
- **Product Management — CRUD (`views/admin/products.php`)**: Create, edit, and delete product listings including category relation, price, stock quantity, badge, image URL, description, and aggregate ratings.
- **Category Management — CRUD (`views/admin/categories.php`)**: Create, update, and remove product categories with custom Lucide icons and descriptions.
- **Order & Payment Management (`views/admin/orders.php`)**: View all customer orders and update payment status and package fulfillment status directly from the order table.
- **Technician Booking Management (`views/admin/booking.php`)**: Create new service bookings manually, assign or auto-assign available technicians, and update booking statuses (*Menunggu*, *Diproses*, *Selesai*, etc.).
- **Customer Directory & History (`views/admin/customers.php`, `views/admin/customer_detail.php`)**: Browse registered customers, contact information, total order counts, and detailed individual transaction histories.
- **Admin Profile Settings (`views/admin/profile.php`)**: Manage administrator profile details and credentials.

### 6. UI/UX & Architecture Highlights
- **Bilingual Interface (`ID` / `EN`)**: Instant client-side translation across storefront and admin pages powered by `assets/js/i18n.js` and persisted in `localStorage`.
- **Independent Dark & Light Themes**: Flicker-free dark mode toggles for both the public storefront and the admin panel (`assets/js/preferences.js`, `assets/js/theme.js`, `assets/js/admin.js`).
- **Clean Separation of Concerns**: Modular structure separating database queries (`repositories/`), form/request handlers (`actions/`), centralized input validation (`validations.php`), reusable layout shells (`components/`), and presentation templates (`pages/`, `views/`).

---

## Tech Stack

- **Backend**: Native PHP 8+ (Procedural architecture with repository & action layers)
- **Database**: MySQL 8+ (`mysqli` with prepared statements)
- **Styling**: Tailwind CSS (CDN) + Custom CSS (`theme.css`, `technician.css`, `admin.css`)
- **Scripting**: Vanilla JavaScript (ES6+)
- **Icons & Typography**: [Lucide Icons](https://lucide.dev/) & [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans)
- **Local Server Environment**: Laragon / XAMPP / WAMP

---

## Project Structure

```text
PWL-SAS/
├── mainpage.php                   # Public storefront homepage
├── validations.php                # Shared server-side input validation helpers
├── actions/                       # Form and action handlers (auth, cart, checkout, CRUD, bookings)
├── assets/
│   ├── css/                       # Shared storefront, technician, and admin stylesheets
│   ├── img/                       # Brand assets and Nexatech logo
│   └── js/                        # Theme manager, ID/EN i18n dictionary, and UI scripts
├── components/
│   ├── admin/                     # Shared admin panel layout (sidebar & topbar)
│   └── landing/                   # Shared public layout, header, and footer
├── config/
│   └── database.php               # MySQL database connection configuration
├── database/
│   └── techhub.sql                # Complete MySQL schema and seed data dump
├── pages/
│   ├── categories/index.php       # Category & brand filter catalog page
│   └── technician/index.php       # Interactive technician service booking page
├── repositories/                  # Reusable SQL query modules per domain
└── views/
    ├── admin/                     # Admin login, dashboard, and management pages
    ├── auth/                      # Customer login and registration pages
    ├── products/laptop.php        # Product detail, rating, and review page
    ├── cart.php                   # Unified product & service shopping cart
    ├── checkout.php               # Order review and payment checkout page
    ├── payment_success.php        # Payment confirmation receipt page
    ├── profile.php                # Customer account profile settings
    └── recommendations.php        # Nexsearch budget-based product finder
```

---

## Database Schema Overview

The database dump is located at [`database/techhub.sql`](database/techhub.sql) (database name: `techhub`) and includes 14 relational tables:

- **Users & Access**: `roles`, `users`, `user_profiles`
- **Catalog & Reviews**: `categories`, `brands`, `category_brands`, `products`, `product_ratings`, `rekomendasi_log`
- **Cart & Transactions**: `carts`, `cart_items`, `orders`, `order_items`, `payments`
- **Technician Services**: `services`, `technicians`, `bookings`

---

## Installation & Setup

1. **Clone the Repository**
   Place the project inside your local web server document root under the folder name `PWL-SAS` (the application routes use the `/PWL-SAS/` base path):
   ```bash
   cd C:/laragon/www
   git clone https://github.com/Dekustaaa/Nextech.git PWL-SAS
   ```

2. **Import the Database**
   - Start **Apache/Nginx** and **MySQL** in Laragon (or XAMPP).
   - Open phpMyAdmin, HeidiSQL, or MySQL CLI and import [`database/techhub.sql`](database/techhub.sql) (it automatically creates and populates the `techhub` database):
     ```bash
     mysql -u root < database/techhub.sql
     ```

3. **Configure Database Connection**
   Verify the credentials in [`config/database.php`](config/database.php) match your local MySQL setup (default configuration):
   ```php
   $host   = "localhost";
   $root   = "root";
   $pass   = "";
   $dbname = "techhub";
   ```

4. **Run the Application**
   - **Public Storefront**: `http://localhost/PWL-SAS/mainpage.php`
   - **Admin Panel**: `http://localhost/PWL-SAS/views/admin/login.php`

---

## Demo Accounts

Use the following pre-seeded accounts from `database/techhub.sql` to test the application:

| Role | Email | Password | Entry URL |
| :--- | :--- | :--- | :--- |
| **Administrator** | `mama@gmail.com` | `sondang` | `/PWL-SAS/views/admin/login.php` |
| **Customer (User)** | `user@gmail.com` | `user` | `/PWL-SAS/views/auth/login.php` |
| **Customer (User)** | `budi@gmail.com` | `richard` | `/PWL-SAS/views/auth/login.php` |
