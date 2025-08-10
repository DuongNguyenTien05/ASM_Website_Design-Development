-- ==============================================
-- HoShop Database Schema
-- ==============================================
-- Tạo database và các bảng cần thiết cho website HoShop
-- 
-- HƯỚNG DẪN:
-- 1. Tạo database tên 'hoshop_db'
-- 2. Chạy file SQL này để tạo các bảng
-- 3. Cập nhật thông tin kết nối trong config/database.php
-- ==============================================

-- Tạo database (chạy lệnh này trước)
CREATE DATABASE IF NOT EXISTS hoshop_db;
USE hoshop_db;

-- ==============================================
-- 1. BẢNG USERS - Quản lý người dùng
-- ==============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Thêm dữ liệu mẫu cho bảng users
INSERT INTO users (username, email, password, phone, address, role) VALUES
('Admin', 'admin@hoshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0123456789', '123 Admin St, TP.HCM', 'admin'),
('Nguyễn Văn A', 'user1@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', '456 User Ave, TP.HCM', 'customer'),
('Trần Thị B', 'user2@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0369852147', '789 Customer Rd, Hà Nội', 'customer');

-- ==============================================
-- 2. BẢNG CATEGORIES - Danh mục sản phẩm
-- ==============================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Thêm dữ liệu mẫu cho bảng categories
INSERT INTO categories (name, slug, description, image) VALUES
('Thiết bị nhà bếp', 'kitchen', 'Các thiết bị nhà bếp hiện đại: bếp từ, lò vi sóng, máy xay sinh tố...', 'https://images.pexels.com/photos/1230679/pexels-photo-1230679.jpeg'),
('Đồ điện gia dụng', 'electronics', 'Tivi, tủ lạnh, máy giặt, điều hòa và các thiết bị điện gia dụng khác', 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg'),
('Đồ vệ sinh nhà tắm', 'bathroom', 'Vòi sen, bồn cầu, lavabo, gương và phụ kiện nhà tắm', 'https://images.pexels.com/photos/6585759/pexels-photo-6585759.jpeg');

-- ==============================================
-- 3. BẢNG PRODUCTS - Sản phẩm
-- ==============================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(15,2) NOT NULL,
    sale_price DECIMAL(15,2) DEFAULT NULL,
    sku VARCHAR(100) UNIQUE,
    category VARCHAR(50) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    gallery TEXT, -- JSON array of images
    stock_quantity INT DEFAULT 0,
    status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
    featured BOOLEAN DEFAULT FALSE,
    weight DECIMAL(8,2),
    dimensions VARCHAR(100),
    brand VARCHAR(100),
    warranty_period INT DEFAULT 12, -- months
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Thêm dữ liệu mẫu cho bảng products
INSERT INTO products (name, slug, description, short_description, price, category, category_id, image, stock_quantity, featured, brand, sku) VALUES
('Máy xay sinh tố Philips HR3573', 'may-xay-sinh-to-philips-hr3573', 'Máy xay sinh tố Philips HR3573 với công suất 1000W, 6 lưỡi dao ProBlend giúp xay nhuyễn mọi loại thực phẩm. Thiết kế hiện đại, dễ sử dụng và vệ sinh.', 'Máy xay sinh tố công suất 1000W, 6 lưỡi dao ProBlend', 1299000, 'kitchen', 1, 'https://images.pexels.com/photos/4065906/pexels-photo-4065906.jpeg', 15, TRUE, 'Philips', 'PH-HR3573'),

('Lò vi sóng Samsung MS28F303TAS', 'lo-vi-song-samsung-ms28f303tas', 'Lò vi sóng Samsung MS28F303TAS 28L với công nghệ Ceramic Enamel, 6 mức công suất. Thiết kế sang trọng, tiết kiệm điện năng.', 'Lò vi sóng 28L, công nghệ Ceramic Enamel', 2499000, 'kitchen', 1, 'https://images.pexels.com/photos/4195504/pexels-photo-4195504.jpeg', 8, TRUE, 'Samsung', 'SS-MS28F303TAS'),

('Tủ lạnh LG Inverter GN-M208PS', 'tu-lanh-lg-inverter-gn-m208ps', 'Tủ lạnh LG Inverter GN-M208PS 208L, công nghệ Inverter tiết kiệm điện, ngăn đông mềm Multi Air Flow. Bảo hành 2 năm chính hãng.', 'Tủ lạnh Inverter 208L, tiết kiệm điện', 7999000, 'electronics', 2, 'https://images.pexels.com/photos/4264049/pexels-photo-4264049.jpeg', 5, TRUE, 'LG', 'LG-GN-M208PS'),

('Smart TV Samsung 43 inch UA43T6500', 'smart-tv-samsung-43-inch-ua43t6500', 'Smart TV Samsung 43 inch UA43T6500 4K Crystal UHD, hệ điều hành Tizen OS, HDR10+, âm thanh Dolby Digital Plus 20W.', 'Smart TV 43 inch 4K Crystal UHD', 8999000, 'electronics', 2, 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg', 12, TRUE, 'Samsung', 'SS-UA43T6500'),

('Máy giặt Panasonic 8.5kg NA-F85A4HRV', 'may-giat-panasonic-85kg-na-f85a4hrv', 'Máy giặt Panasonic 8.5kg NA-F85A4HRV với công nghệ ActiveFoam, StainMaster+, U Filter. Tiết kiệm nước và điện năng.', 'Máy giặt 8.5kg, công nghệ ActiveFoam', 6299000, 'electronics', 2, 'https://images.pexels.com/photos/3746981/pexels-photo-3746981.jpeg', 7, FALSE, 'Panasonic', 'PN-NA-F85A4HRV'),

('Bộ vòi sen TOTO TBG04302V', 'bo-voi-sen-toto-tbg04302v', 'Bộ vòi sen TOTO TBG04302V cao cấp, chất liệu đồng thau mạ chrome sáng bóng, tay sen 3 chế độ phun nước.', 'Bộ vòi sen cao cấp, đồng thau mạ chrome', 899000, 'bathroom', 3, 'https://images.pexels.com/photos/6585759/pexels-photo-6585759.jpeg', 20, FALSE, 'TOTO', 'TT-TBG04302V'),

('Lavabo INAX AL-2398V', 'lavabo-inax-al-2398v', 'Lavabo INAX AL-2398V chất liệu sứ cao cấp, thiết kế thanh lịch, dễ vệ sinh. Kích thước 60x50cm phù hợp mọi không gian.', 'Lavabo sứ cao cấp 60x50cm', 1599000, 'bathroom', 3, 'https://images.pexels.com/photos/6585765/pexels-photo-6585765.jpeg', 10, FALSE, 'INAX', 'IN-AL-2398V'),

('Điều hòa Daikin 1.5HP FTKC35UAVMV', 'dieu-hoa-daikin-15hp-ftkc35uavmv', 'Điều hòa Daikin 1.5HP FTKC35UAVMV Inverter, gas R32 thân thiện môi trường, làm lạnh nhanh, tiết kiệm điện năng.', 'Điều hòa Inverter 1.5HP, gas R32', 12999000, 'electronics', 2, 'https://images.pexels.com/photos/2724748/pexels-photo-2724748.jpeg', 6, TRUE, 'Daikin', 'DK-FTKC35UAVMV');

-- ==============================================
-- 4. BẢNG CART - Giỏ hàng
-- ==============================================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
);

-- ==============================================
-- 5. BẢNG ORDERS - Đơn hàng
-- ==============================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(20) UNIQUE,
    total_amount DECIMAL(15,2) NOT NULL,
    discount_amount DECIMAL(15,2) DEFAULT 0,
    shipping_fee DECIMAL(15,2) DEFAULT 0,
    tax_amount DECIMAL(15,2) DEFAULT 0,
    status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    payment_method ENUM('cod', 'bank_transfer', 'credit_card', 'e_wallet') DEFAULT 'cod',
    shipping_address TEXT,
    billing_address TEXT,
    notes TEXT,
    shipped_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ==============================================
-- 6. BẢNG ORDER_ITEMS - Chi tiết đơn hàng
-- ==============================================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    product_sku VARCHAR(100),
    quantity INT NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    total DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ==============================================
-- 7. BẢNG CONTACTS - Liên hệ từ khách hàng
-- ==============================================
CREATE TABLE contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'processing', 'resolved') DEFAULT 'new',
    admin_reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ==============================================
-- 8. BẢNG COUPONS - Mã giảm giá
-- ==============================================
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    type ENUM('fixed', 'percentage') DEFAULT 'fixed',
    value DECIMAL(15,2) NOT NULL,
    minimum_amount DECIMAL(15,2) DEFAULT 0,
    usage_limit INT DEFAULT NULL,
    used_count INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    starts_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Thêm dữ liệu mẫu cho bảng coupons
INSERT INTO coupons (code, name, description, type, value, minimum_amount, usage_limit, starts_at, expires_at) VALUES
('WELCOME10', 'Giảm 10% cho khách hàng mới', 'Giảm giá 10% cho đơn hàng đầu tiên', 'percentage', 10.00, 500000, 100, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY)),
('FREESHIP', 'Miễn phí vận chuyển', 'Miễn phí vận chuyển cho đơn hàng trên 1 triệu', 'fixed', 50000, 1000000, 200, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY)),
('SALE50K', 'Giảm 50K', 'Giảm giá 50,000đ cho đơn hàng trên 2 triệu', 'fixed', 50000, 2000000, 50, NOW(), DATE_ADD(NOW(), INTERVAL 15 DAY));

-- ==============================================
-- 9. BẢNG REVIEWS - Đánh giá sản phẩm
-- ==============================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    order_id INT,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(200),
    comment TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_product_order (user_id, product_id, order_id)
);

-- ==============================================
-- 10. BẢNG WISHLIST - Danh sách yêu thích
-- ==============================================
CREATE TABLE wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
);

-- ==============================================
-- 11. BẢNG PRODUCT_ATTRIBUTES - Thuộc tính sản phẩm
-- ==============================================
CREATE TABLE product_attributes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    attribute_name VARCHAR(100) NOT NULL,
    attribute_value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Thêm dữ liệu mẫu cho bảng product_attributes
INSERT INTO product_attributes (product_id, attribute_name, attribute_value) VALUES
(1, 'Công suất', '1000W'),
(1, 'Dung tích', '2L'),
(1, 'Chất liệu', 'Nhựa ABS, Thép không gỉ'),
(1, 'Xuất xứ', 'Trung Quốc'),
(2, 'Dung tích', '28L'),
(2, 'Công suất', '900W'),
(2, 'Kích thước', '51.7 x 48.9 x 29.7 cm'),
(3, 'Dung tích', '208L'),
(3, 'Kích thước', '54.5 x 59.2 x 144.5 cm'),
(3, 'Tiêu thụ điện', '110W/24h');

-- ==============================================
-- 12. BẢNG ADMIN_LOGS - Nhật ký quản trị
-- ==============================================
CREATE TABLE admin_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ==============================================
-- 13. INDEXES cho tối ưu hiệu suất
-- ==============================================

-- Users indexes
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_status ON users(status);

-- Products indexes
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_products_status ON products(status);
CREATE INDEX idx_products_featured ON products(featured);
CREATE INDEX idx_products_price ON products(price);
CREATE INDEX idx_products_created_at ON products(created_at);

-- Orders indexes
CREATE INDEX idx_orders_user_id ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_created_at ON orders(created_at);
CREATE INDEX idx_orders_order_number ON orders(order_number);

-- Order items indexes
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_order_items_product_id ON order_items(product_id);

-- Reviews indexes
CREATE INDEX idx_reviews_product_id ON reviews(product_id);
CREATE INDEX idx_reviews_user_id ON reviews(user_id);
CREATE INDEX idx_reviews_status ON reviews(status);

-- Contacts indexes
CREATE INDEX idx_contacts_status ON contacts(status);
CREATE INDEX idx_contacts_created_at ON contacts(created_at);

-- ==============================================
-- 14. TRIGGERS cho tự động cập nhật
-- ==============================================

-- Trigger tự động sinh order_number
DELIMITER //
CREATE TRIGGER generate_order_number
    BEFORE INSERT ON orders
    FOR EACH ROW
BEGIN
    IF NEW.order_number IS NULL THEN
        SET NEW.order_number = CONCAT('ORD', YEAR(NOW()), LPAD(MONTH(NOW()), 2, '0'), LPAD(DAY(NOW()), 2, '0'), LPAD(NEW.id, 6, '0'));
    END IF;
END//
DELIMITER ;

-- Trigger cập nhật total trong order_items
DELIMITER //
CREATE TRIGGER calculate_order_item_total
    BEFORE INSERT ON order_items
    FOR EACH ROW
BEGIN
    SET NEW.total = NEW.quantity * NEW.price;
END//

CREATE TRIGGER update_order_item_total
    BEFORE UPDATE ON order_items
    FOR EACH ROW
BEGIN
    SET NEW.total = NEW.quantity * NEW.price;
END//
DELIMITER ;

-- ==============================================
-- 15. VIEWS cho báo cáo
-- ==============================================

-- View thống kê sản phẩm bán chạy
CREATE VIEW top_selling_products AS
SELECT 
    p.id,
    p.name,
    p.price,
    p.category,
    SUM(oi.quantity) as total_sold,
    SUM(oi.total) as total_revenue
FROM products p
JOIN order_items oi ON p.id = oi.product_id
JOIN orders o ON oi.order_id = o.id
WHERE o.status IN ('delivered', 'shipped')
GROUP BY p.id, p.name, p.price, p.category
ORDER BY total_sold DESC;

-- View thống kê doanh thu theo tháng
CREATE VIEW monthly_revenue AS
SELECT 
    YEAR(created_at) as year,
    MONTH(created_at) as month,
    COUNT(*) as total_orders,
    SUM(total_amount) as total_revenue
FROM orders 
WHERE status IN ('delivered', 'shipped')
GROUP BY YEAR(created_at), MONTH(created_at)
ORDER BY year DESC, month DESC;

-- View sản phẩm có đánh giá cao
CREATE VIEW highly_rated_products AS
SELECT 
    p.id,
    p.name,
    p.price,
    p.category,
    AVG(r.rating) as average_rating,
    COUNT(r.id) as review_count
FROM products p
LEFT JOIN reviews r ON p.id = r.product_id AND r.status = 'approved'
GROUP BY p.id, p.name, p.price, p.category
HAVING review_count > 0
ORDER BY average_rating DESC, review_count DESC;

-- ==============================================
-- 16. THÊM DỮ LIỆU MẪU CHO TESTING
-- ==============================================

-- Thêm một số đơn hàng mẫu
INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, shipping_address) VALUES
(2, 'ORD20241201000001', 1299000, 'delivered', 'paid', '456 User Ave, TP.HCM'),
(3, 'ORD20241202000002', 8999000, 'shipped', 'paid', '789 Customer Rd, Hà Nội'),
(2, 'ORD20241203000003', 2499000, 'processing', 'paid', '456 User Ave, TP.HCM');

-- Thêm chi tiết đơn hàng
INSERT INTO order_items (order_id, product_id, product_name, product_sku, quantity, price, total) VALUES
(1, 1, 'Máy xay sinh tố Philips HR3573', 'PH-HR3573', 1, 1299000, 1299000),
(2, 4, 'Smart TV Samsung 43 inch UA43T6500', 'SS-UA43T6500', 1, 8999000, 8999000),
(3, 2, 'Lò vi sóng Samsung MS28F303TAS', 'SS-MS28F303TAS', 1, 2499000, 2499000);

-- Thêm một số đánh giá mẫu
INSERT INTO reviews (user_id, product_id, order_id, rating, title, comment, status) VALUES
(2, 1, 1, 5, 'Sản phẩm tuyệt vời!', 'Máy xay rất mạnh mẽ, xay nhuyễn mọi loại trái cây. Thiết kế đẹp, dễ sử dụng.', 'approved'),
(3, 4, 2, 4, 'TV chất lượng tốt', 'Hình ảnh sắc nét, màu sắc đẹp. Hệ điều hành mượt mà. Giá cả hợp lý.', 'approved');

-- Thêm một số liên hệ mẫu
INSERT INTO contacts (name, email, phone, subject, message) VALUES
('Nguyễn Văn C', 'customer1@gmail.com', '0123456789', 'Hỏi về bảo hành', 'Tôi muốn hỏi về chính sách bảo hành của sản phẩm máy xay sinh tố Philips.'),
('Trần Thị D', 'customer2@gmail.com', '0987654321', 'Đặt hàng', 'Tôi muốn đặt mua tủ lạnh LG, có thể giao hàng tận nơi không?');

-- ==============================================
-- HOÀN THÀNH THIẾT LẬP DATABASE
-- ==============================================

SELECT 'Database setup completed successfully!' as message;

-- Hiển thị thông tin tổng quan
SELECT 
    'Tables created' as info,
    COUNT(*) as count
FROM information_schema.tables 
WHERE table_schema = 'hoshop_db';

SELECT 
    'Sample data inserted' as info,
    CONCAT(
        (SELECT COUNT(*) FROM users), ' users, ',
        (SELECT COUNT(*) FROM categories), ' categories, ',
        (SELECT COUNT(*) FROM products), ' products, ',
        (SELECT COUNT(*) FROM orders), ' orders'
    ) as details;