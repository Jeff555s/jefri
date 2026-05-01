-- Toko Mas Uda - Complete Database Schema & Sample Data
-- Version: 1.0
-- Date: May 2026
-- READY TO IMPORT!

-- Drop & Recreate Database (CLEAN START)
DROP DATABASE IF EXISTS toko_mas_uda;
CREATE DATABASE toko_mas_uda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_mas_uda;

-- ==========================================
-- Table 1: USERS (Owner, Admin, Customer)
-- ==========================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner', 'admin', 'customer') NOT NULL DEFAULT 'customer',
    full_name VARCHAR(150),
    phone VARCHAR(20),
    address TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    reset_token VARCHAR(255) NULL,
    reset_token_expiry DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- Table 2: PRODUCTS
-- ==========================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_code VARCHAR(50) UNIQUE NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    category VARCHAR(100),
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    stock_min INT DEFAULT 5,
    image_path VARCHAR(255) NULL,
    barcode VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_product_code (product_code),
    INDEX idx_barcode (barcode),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- Table 3: SALES TRANSACTIONS
-- ==========================================
CREATE TABLE sales (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(12, 2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_invoice (invoice_number),
    INDEX idx_user (user_id),
    INDEX idx_date (sale_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- Table 4: SALES DETAILS (Line Items)
-- ==========================================
CREATE TABLE sales_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    INDEX idx_sale (sale_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- Table 5: SHOPPING CART
-- ==========================================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- Table 6: STOCK MOVEMENTS (History)
-- ==========================================
CREATE TABLE stock_movements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    movement_type ENUM('in', 'out') NOT NULL,
    quantity INT NOT NULL,
    reference_type VARCHAR(50) NULL,
    reference_id INT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    INDEX idx_product (product_id),
    INDEX idx_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- Table 7: REPORTS SUMMARY (Daily)
-- ==========================================
CREATE TABLE reports_summary (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_date DATE UNIQUE NOT NULL,
    total_sales DECIMAL(12, 2) DEFAULT 0,
    total_transactions INT DEFAULT 0,
    total_items_sold INT DEFAULT 0,
    profit DECIMAL(12, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_date (report_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- INSERT DEFAULT USERS
-- ==========================================
-- Password: admin123 (BCrypt hashed - VERIFIED)
INSERT INTO users (username, email, password, role, full_name, phone, status) VALUES
('owner', 'owner@tokomasuda.com', '$2y$10$UvRVQwIf0UHDQ96mlMr5lOAlfMOvyQpSyI0JL1xX1xF5ypDqC8/s6', 'owner', 'Owner Toko Mas Uda', '+62 812-3456-789', 'active'),
('admin', 'admin@tokomasuda.com', '$2y$10$UvRVQwIf0UHDQ96mlMr5lOAlfMOvyQpSyI0JL1xX1xF5ypDqC8/s6', 'admin', 'Admin Toko Mas Uda', '+62 812-3456-790', 'active'),
('customer', 'customer@tokomasuda.com', '$2y$10$UvRVQwIf0UHDQ96mlMr5lOAlfMOvyQpSyI0JL1xX1xF5ypDqC8/s6', 'customer', 'Pelanggan Toko Mas Uda', '+62 812-3456-791', 'active');

-- ==========================================
-- INSERT SAMPLE PRODUCTS
-- ==========================================
INSERT INTO products (product_code, product_name, category, description, price, stock, stock_min, barcode) VALUES
('MAS-001', 'Keripik Singkong Pedas', 'Makanan Ringan', 'Keripik singkong renyah dengan rasa pedas yang menggugah selera', 15000.00, 100, 10, 'MAS-00000001'),
('MAS-002', 'Kacang Goreng Gula', 'Makanan Ringan', 'Kacang goreng manis dengan lapisan gula yang gurih', 20000.00, 80, 10, 'MAS-00000002'),
('MAS-003', 'Roti Tawar', 'Roti & Pastry', 'Roti tawar putih berkualitas premium', 30000.00, 50, 5, 'MAS-00000003'),
('MAS-004', 'Cookies Coklat', 'Kue & Cookies', 'Kue kering coklat lezat dengan topping kacang', 25000.00, 60, 10, 'MAS-00000004'),
('MAS-005', 'Dodol Tape', 'Makanan Tradisional', 'Dodol tape tradisional asli Cilegon', 35000.00, 40, 5, 'MAS-00000005'),
('MAS-006', 'Martabak Telur', 'Makanan Goreng', 'Martabak goreng isi telur dan daging cincang', 18000.00, 75, 10, 'MAS-00000006'),
('MAS-007', 'Tahu Goreng', 'Makanan Goreng', 'Tahu goreng kuning garing dengan bumbu spesial', 12000.00, 90, 15, 'MAS-00000007'),
('MAS-008', 'Perkedel', 'Makanan Goreng', 'Perkedel kentang gurih dengan parutan keju', 10000.00, 120, 20, 'MAS-00000008'),
('MAS-009', 'Carica Coklat', 'Makanan Ringan', 'Carica buah dengan lapisan coklat premium', 22000.00, 55, 10, 'MAS-00000009'),
('MAS-010', 'Bolu Kukus', 'Kue & Cookies', 'Bolu kukus lembut dengan berbagai rasa', 28000.00, 45, 8, 'MAS-00000010');

-- ==========================================
-- COMPLETION MESSAGE
-- ==========================================
-- Database setup complete! All tables created and sample data loaded.
-- Ready to use!
-- 
-- Demo Accounts (Password: admin123):
-- 1. Owner:    owner    / admin123
-- 2. Admin:    admin    / admin123
-- 3. Customer: customer / admin123
--
-- Access: http://localhost/toko_mas_FINAL_FIX/login.php
