-- 1️⃣ Create Database
CREATE DATABASE IF NOT EXISTS megamall;
USE megamall;

-- 2️⃣ Admin Table (login credentials)
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

-- Default admin login: username = admin, password = 123456
INSERT INTO admin (username,password) VALUES ('admin','123456');

-- 3️⃣ Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

-- 4️⃣ Orders Table (Customer orders)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    customer_name VARCHAR(255),
    customer_phone VARCHAR(20),
    location VARCHAR(255),
    total_price DECIMAL(10,2),
    cod_tax DECIMAL(10,2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);