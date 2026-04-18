-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS baby_db CHARACTER SET utf8 COLLATE utf8_general_ci;
USE baby_db;

-- جدول المنتجات
CREATE TABLE IF NOT EXISTS products (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    price    INT NOT NULL,
    oldPrice INT DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    image    VARCHAR(200) NOT NULL,
    discount INT DEFAULT 0
);

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- جدول السلة
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    qty        INT DEFAULT 1,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- إدخال المنتجات
INSERT INTO products (name, price, oldPrice, category, image, discount) VALUES
('Girly Dress',          3150, 3500,  'clothes', 'p2clothes.jpg',       10),
('Baby Shoes',           3680, 4000,  'shoes',   'p1shoes.jpg',          8),
('Duck Toy',              800,  800,  'toys',    'p6games.jpg',           0),
('Pampers',              1280, 1280,  'other',   'p4onther.jpg',          0),
('Stroller',            18000, 20000, 'other',   'p3onther.jpg',         15),
('Penguin Toy',           800,  800,  'toys',    'p5games.jpg',           0),
('Nestlé Cerelac',       1140, 1200,  'other',   'p5onther.jpg',          5),
('Shirt Boy',            2800, 3000,  'clothes', 'p3clothes (2).jpg',     7),
('Girl\'s Shoe',         3900, 4000,  'shoes',   'p2shoes.jpg',         2),
('Little Princess Dress',7600, 8000,  'clothes', 'p1clothes.jpg',         5),
('Baby Milk Bottle',      900,  900,  'other',   'p2onther.jpg',          0),
('Sweet Dreams Set',     3900, 4200,  'clothes', 'p6shoes.jpg',          10);