-- ============================================
-- Clothify Database Initialization Script
-- ============================================
-- Script này sẽ tạo database và tất cả các bảng
-- Sử dụng: mysql -u username -p < init.sql
-- ============================================

-- Xóa database cũ nếu tồn tại (CẨN THẬN!)
-- DROP DATABASE IF EXISTS clothify;

-- Tạo database mới
CREATE DATABASE IF NOT EXISTS clothify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE clothify;

-- Chạy file schema để tạo tất cả các bảng
SOURCE sql/database/schema.sql;

-- ============================================
-- Hoàn tất khởi tạo database
-- ============================================
SELECT 'Database initialized successfully!' AS message;


