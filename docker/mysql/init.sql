-- Init DB + tables + seed
CREATE DATABASE IF NOT EXISTS mini_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_stock;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  sku VARCHAR(64) NOT NULL UNIQUE,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  quantity INT NOT NULL DEFAULT 0,
  min_qty INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS movements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  type ENUM('IN','OUT') NOT NULL,
  quantity INT NOT NULL,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mov_prod FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO products (name, sku, price, quantity, min_qty) VALUES
('Clavier mécanique','KB-001', 399.90, 25, 5),
('Souris gaming','MS-404', 249.00, 40, 8),
('Écran 24"','SC-240', 1399.00, 12, 3),
('SSD 1To','SSD-1T', 1099.00, 30, 6);
