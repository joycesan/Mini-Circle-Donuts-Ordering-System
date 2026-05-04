CREATE DATABASE IF NOT EXISTS mini_circle_orders CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_circle_orders;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS gcash_settings;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  photo VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  product_name VARCHAR(160) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  status ENUM('Available','Sold Out','Hidden') NOT NULL DEFAULT 'Available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(40) NOT NULL UNIQUE,
  customer_name VARCHAR(160) NOT NULL,
  contact_number VARCHAR(40) NOT NULL,
  email VARCHAR(160) NULL,
  address TEXT NOT NULL,
  order_type ENUM('Delivery','Pick-up') NOT NULL DEFAULT 'Delivery',
  preferred_datetime DATETIME NOT NULL,
  notes TEXT NULL,
  subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  payment_method VARCHAR(80) NOT NULL,
  payment_status ENUM('Unpaid','Pending','Paid','Failed','Refunded') NOT NULL DEFAULT 'Unpaid',
  order_status ENUM('Pending','Confirmed','Preparing','Out for Delivery','Ready for Pick-up','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(160) NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  payment_gateway VARCHAR(80) NOT NULL,
  payment_reference VARCHAR(160) NULL,
  checkout_url TEXT NULL,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('Unpaid','Pending','Paid','Failed','Refunded') NOT NULL DEFAULT 'Unpaid',
  proof_image VARCHAR(255) NULL,
  paid_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NULL,
  message VARCHAR(255) NOT NULL,
  status ENUM('unread','read') NOT NULL DEFAULT 'unread',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notif_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  business_name VARCHAR(160) NOT NULL,
  business_logo VARCHAR(255) NULL,
  business_contact VARCHAR(80) NULL,
  business_address TEXT NULL,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 80,
  opening_hours VARCHAR(160) NULL,
  customer_theme VARCHAR(40) NOT NULL DEFAULT 'pastel',
  customer_background_image VARCHAR(255) NULL,
  admin_theme VARCHAR(40) NOT NULL DEFAULT 'warm'
) ENGINE=InnoDB;

CREATE TABLE gcash_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  gcash_name VARCHAR(160) NULL,
  gcash_number VARCHAR(80) NULL,
  gcash_qr VARCHAR(255) NULL,
  payment_gateway VARCHAR(80) NOT NULL DEFAULT 'paymongo',
  public_key TEXT NULL,
  secret_key TEXT NULL,
  webhook_secret TEXT NULL,
  mode ENUM('test','live') NOT NULL DEFAULT 'test'
) ENGINE=InnoDB;

-- No default admin is inserted here.
-- After importing this database, open owner_setup.php so the real business owner can create the first admin account.

INSERT INTO categories (category_name) VALUES
('Tops'), ('Bottoms'), ('Dresses'), ('Outerwear'), ('Bags & Accessories');

INSERT INTO products (category_id, product_name, description, price, stock, image, status) VALUES
(1, 'Floral Chiffon Blouse', 'Lightweight preloved floral blouse with a soft and elegant look.', 180.00, 8, NULL, 'Available'),
(1, 'Korean Ribbed Knit Top', 'Trendy fitted top that pairs well with skirts or jeans.', 220.00, 6, NULL, 'Available'),
(2, 'High-Waist Straight Denim', 'Affordable ukay denim with flattering high-waist cut.', 280.00, 5, NULL, 'Available'),
(3, 'Vintage Midi Dress', 'Chic preloved midi dress perfect for casual dates and special days.', 350.00, 4, NULL, 'Available'),
(4, 'Oversized Denim Jacket', 'Classic layering piece for streetwear and cool-weather outfits.', 420.00, 3, NULL, 'Available'),
(5, 'Mini Shoulder Bag', 'Cute and affordable fashion bag to match your favorite outfit.', 200.00, 7, NULL, 'Available');

INSERT INTO settings (business_name, business_logo, business_contact, business_address, delivery_fee, opening_hours, customer_theme, customer_background_image, admin_theme) VALUES
('Ukay Chic Closet', NULL, '0912-345-6789', 'Baguio City, Philippines', 80.00, '10:00 AM - 7:00 PM', 'pastel', NULL, 'warm');

INSERT INTO gcash_settings (gcash_name, gcash_number, gcash_qr, payment_gateway, public_key, secret_key, webhook_secret, mode) VALUES
('Ukay Chic Closet', '09XX-XXX-XXXX', NULL, 'paymongo', '', '', '', 'test');
