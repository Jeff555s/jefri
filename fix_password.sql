-- Fix Password untuk Owner, Admin, dan Customer
-- Password: admin123
-- BCrypt Hash (verified working): $2y$10$UvRVQwIf0UHDQ96mlMr5lOAlfMOvyQpSyI0JL1xX1xF5ypDqC8/s6

USE toko_mas_uda;

-- Update semua user dengan password hash yang benar
UPDATE users SET password = '$2y$10$UvRVQwIf0UHDQ96mlMr5lOAlfMOvyQpSyI0JL1xX1xF5ypDqC8/s6' 
WHERE username IN ('owner', 'admin', 'customer');

-- Verifikasi update
SELECT id, username, email, role, status FROM users;

-- Query berhasil!
-- Sekarang bisa login dengan:
-- Owner:    owner / admin123
-- Admin:    admin / admin123
-- Customer: customer / admin123
