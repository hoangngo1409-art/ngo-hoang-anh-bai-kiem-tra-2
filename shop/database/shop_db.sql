SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS products (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(150)  NOT NULL,
    price    DECIMAL(12,2) NOT NULL,
    quantity INT           NOT NULL DEFAULT 0   -- số lượng tồn kho
);

CREATE TABLE IF NOT EXISTS orders (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100)  NOT NULL,
    total_amount  DECIMAL(14,2) NOT NULL,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price, quantity) VALUES
    ('Chuột không dây Logitech M331', 350000, 20),
    ('Bàn phím cơ Akko 3087',         990000, 10),
    ('Tai nghe Sony WH-CH520',       1290000, 15),
    ('USB Kingston 64GB',             150000, 50);
