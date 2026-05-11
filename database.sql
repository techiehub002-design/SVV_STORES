-- ============================================
-- SVV Oil Stores - Complete Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS svv_oil_stores CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE svv_oil_stores;

-- =====================
-- ADMIN TABLE
-- =====================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username=admin, password=admin123 (bcrypt)
INSERT INTO admin (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@svvoilstores.com');

-- =====================
-- PRODUCTS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price_per_unit DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'litre',
    image_url VARCHAR(255),
    category VARCHAR(100),
    stock INT DEFAULT 100,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price_per_unit, unit, category) VALUES
('Groundnut Oil',  'Cold pressed traditional oil, Rich in Vitamin E, Best for cooking',        240.00, 'litre', 'cooking'),
('Sesame Oil',     'Pure gingelly oil, Traditional aroma, Healthy for heart and skin',         400.00, 'litre', 'cooking'),
('Coconut Oil',    'Fresh coconut extraction, Multi-purpose oil, Natural and pure',            400.00, 'litre', 'cooking'),
('Deepam Oil',     'Traditional lamp oil, Long lasting lighting, Spiritual usage',             200.00, 'litre', 'spiritual'),
('Brown Sugar',    'Natural sweetener, Chemical free, Healthy alternative to white sugar',      80.00, 'kg',    'sweetener');

-- =====================
-- ORDERS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(30) NOT NULL UNIQUE,
    customer_name VARCHAR(200) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    product_total DECIMAL(10,2) NOT NULL,
    delivery_charge DECIMAL(10,2) DEFAULT 0,
    grand_total DECIMAL(10,2) NOT NULL,
    street TEXT,
    district VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    status ENUM('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =====================
-- PAYMENTS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(30) NOT NULL,
    transaction_id VARCHAR(100),
    payment_method VARCHAR(50) DEFAULT 'UPI',
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','success','failed') DEFAULT 'pending',
    upi_ref VARCHAR(200),
    payment_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
);

-- =====================
-- TESTIMONIALS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    location VARCHAR(100),
    review TEXT NOT NULL,
    rating TINYINT DEFAULT 5,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO testimonials (customer_name, location, review, rating) VALUES
('Meena Devi',      'Cuddalore',    'Amazing quality oil! The groundnut oil has a wonderful aroma and taste. My family loves it!', 5),
('Rajan Kumar',     'Villupuram',   'Pure and natural sesame oil – exactly what I was looking for. Will order again!', 5),
('Priya Subramani', 'Pondicherry',  'The coconut oil is so pure and fresh. Far better than store-bought oils. Highly recommend SVV Oil Stores!', 5),
('Anbu Selvan',     'Chidambaram',  'Best traditional chekku oil I have ever used. Delivery was fast and packaging was excellent.', 5);
