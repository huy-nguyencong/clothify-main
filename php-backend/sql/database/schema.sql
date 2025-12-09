

-- Table User:
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table Admin:
CREATE TABLE IF NOT EXISTS admins (
    userId INT PRIMARY KEY,
    phone VARCHAR(20),
    position VARCHAR(100),
    FOREIGN KEY (userId) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table Customer:
CREATE TABLE IF NOT EXISTS customers (
    userId INT PRIMARY KEY,
    phone VARCHAR(20),
    gender ENUM('male', 'female', 'other'),
    age INT,
    FOREIGN KEY (userId) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. PRODUCT MANAGEMENT TABLES
-- ============================================

-- Table Category:
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table Product:
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    soldQuantity INT DEFAULT 0,
    stock INT DEFAULT 0,
    categoryId INT,
    slug VARCHAR(255) UNIQUE,
    adminId INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoryId) REFERENCES categories (id) ON DELETE SET NULL,
    FOREIGN KEY (adminId) REFERENCES admins (userId) ON DELETE SET NULL,
    INDEX idx_category (categoryId),
    INDEX idx_slug (slug),
    INDEX idx_name (name),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table ProductImage:
CREATE TABLE IF NOT EXISTS productImages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    productId INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (productId) REFERENCES products (id) ON DELETE CASCADE,
    INDEX idx_product (productId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng product_sizes: Kích thước sản phẩm
CREATE TABLE IF NOT EXISTS productSizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    productId INT NOT NULL,
    sizeName VARCHAR(255) NOT NULL,
    FOREIGN KEY (productId) REFERENCES products (id) ON DELETE CASCADE,
    INDEX idx_product (productId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table ProductColor:
CREATE TABLE IF NOT EXISTS productColors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    productId INT NOT NULL,
    colorName VARCHAR(255) NOT NULL,
    FOREIGN KEY (productId) REFERENCES products (id) ON DELETE CASCADE,
    INDEX idx_product (productId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. CART MANAGEMENT TABLES
-- ============================================

-- Bảng carts: Giỏ hàng
CREATE TABLE IF NOT EXISTS carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    customerId INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng product_cart: Liên kết sản phẩm với giỏ hàng
CREATE TABLE IF NOT EXISTS productCart (
    cartId INT NOT NULL,
    productId INT NOT NULL,
    PRIMARY KEY (cartId, productId),
    FOREIGN KEY (cartId) REFERENCES carts (id) ON DELETE CASCADE,
    FOREIGN KEY (productId) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. ORDER MANAGEMENT TABLES
-- ============================================

-- Bảng orders: Đơn hàng
CREATE TABLE IF NOT EXISTS orders (
    orderCode VARCHAR(20) PRIMARY KEY,
    customerId INT NOT NULL,
    totalAmount DECIMAL(10, 2) NOT NULL,
    totalQuantity INT NOT NULL DEFAULT 0,
    discountAmount DECIMAL(10, 2) DEFAULT 0,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customerId) REFERENCES customers (userId) ON DELETE CASCADE,
    INDEX idx_customer (customerId),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_orderCode (orderCode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng product_order: Liên kết sản phẩm với đơn hàng
CREATE TABLE IF NOT EXISTS productOrder (
    orderCode VARCHAR(20) NOT NULL,
    productId INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (orderCode, productId),
    FOREIGN KEY (orderCode) REFERENCES orders (orderCode) ON DELETE CASCADE,
    FOREIGN KEY (productId) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. NEWS & CONTENT TABLES
-- ============================================

-- Table News:
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    status ENUM('draft', 'published', 'private') DEFAULT 'published',
    tag VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    adminId INT NOT NULL,
    slug VARCHAR(255) UNIQUE,
    FOREIGN KEY (adminId) REFERENCES admins (userId) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_slug (slug),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table Comment:
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customerId INT NOT NULL,
    commentableType VARCHAR(50) NOT NULL, -- 'news', 'product', etc.
    commentableId INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customerId) REFERENCES customers (userId) ON DELETE CASCADE,
    INDEX idx_commentable (commentableType, commentableId),
    INDEX idx_customer (customerId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. REVIEW TABLES
-- ============================================

-- Table Review:
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customerId INT NOT NULL,
    productId INT NOT NULL,
    content TEXT,
    rate NUMERIC(2, 1) NOT NULL CHECK (rate >= 0 AND rate <= 5),
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customerId) REFERENCES customers (userId) ON DELETE CASCADE,
    FOREIGN KEY (productId) REFERENCES products (id) ON DELETE CASCADE,
    INDEX idx_product (productId),
    INDEX idx_customer (customerId),
    INDEX idx_rate (rate)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. SHIPMENT TABLES
-- ============================================

-- Table ShipmentInfo:
CREATE TABLE IF NOT EXISTS shipmentInfos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    addressLine VARCHAR(255) NOT NULL,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'Vietnam',
    postalCode VARCHAR(20),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_city (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table CustomerShipment:
CREATE TABLE IF NOT EXISTS customerShipments (
    customerId INT NOT NULL,
    shipmentId INT NOT NULL,
    isDefault BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (customerId, shipmentId),
    FOREIGN KEY (customerId) REFERENCES customers (userId) ON DELETE CASCADE,
    FOREIGN KEY (shipmentId) REFERENCES shipmentInfos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. FAQ TABLES
-- ============================================

-- Bảng faq_categories: Danh mục FAQ
CREATE TABLE IF NOT EXISTS faqCategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng faqs: Câu hỏi thường gặp
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    categoryId INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoryId) REFERENCES faqCategories (id) ON DELETE SET NULL,
    INDEX idx_category (categoryId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. SETTINGS TABLES
-- ============================================

-- Table Settings:
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    address VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(100),
    logo VARCHAR(255),
    terms TEXT,
    privacy TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng about_us_contents: Nội dung trang giới thiệu
CREATE TABLE IF NOT EXISTS aboutUsContents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slogan VARCHAR(255),
    journey TEXT,
    mission TEXT,
    vision TEXT,
    settingId INT,
    FOREIGN KEY (settingId) REFERENCES settings (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng social_networks: Mạng xã hội
CREATE TABLE IF NOT EXISTS socialNetworks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon VARCHAR(50),
    settingId INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (settingId) REFERENCES settings (id) ON DELETE CASCADE,
    INDEX idx_setting (settingId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- END OF SCHEMA
-- ============================================