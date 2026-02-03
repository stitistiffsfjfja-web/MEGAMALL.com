# MegaMall PHP All-in-One Website

This is a simple e-commerce simulation website built with **PHP & MySQL**.  
It includes a **Customer order page** and an **Admin panel** to manage products and orders.

---

## Features

### Customer Side
- Place order by selecting **product**
- Enter **Name, Phone, Location**
- COD (Cash on Delivery) **20 PKR automatically added**
- Orders stored in database

### Admin Panel
- Login with **username/password**
- Add new products
- View all orders with details: Customer Name, Phone, Location, Product, COD, Total Price, Date

---

## Database Setup

1. Open **phpMyAdmin** (localhost/XAMPP) or hosting database panel.
2. Run `sql/setup.sql` file.
   - This will create:
     - `megamall` database
     - `admin` table (default login: `admin / 123456`)
     - `products` table
     - `orders` table

---

## How to Use

1. Place `index.php` file in your server root (XAMPP: `htdocs`, Hosting: `public_html`)
2. Update database credentials in `index.php` if needed:

```php
$conn = new mysqli("localhost", "DB_USER", "DB_PASSWORD", "megamall");