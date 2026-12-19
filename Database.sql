CREATE DATABASE IF NOT EXISTS dineease_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE dineease_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE menu_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255),
    is_available BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pickup_date DATE NOT NULL,
    pickup_time TIME NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM(
        'Pending',
        'Preparing',
        'Ready',
        'Completed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Pending',
    special_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (order_id)
    REFERENCES orders(order_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    FOREIGN KEY (item_id)
    REFERENCES menu_items(item_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guest_count INT NOT NULL,
    special_requests TEXT,
    status ENUM('Pending', 'Confirmed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
);

INSERT INTO users
(full_name, email, password_hash, phone, role)
VALUES
('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0123456789', 'admin'),
('John Tan', 'john@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01122334455', 'customer'),
('Mary Lee', 'mary@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01233445566', 'customer');

INSERT INTO menu_items
(name, category, description, price, image_path, is_available)
VALUES
('Chicken Rice', 'Main Course', 'Steamed chicken with rice', 8.00, 'uploads/chicken_rice.jpg', TRUE),
('Fried Rice', 'Main Course', 'Chinese-style fried rice', 7.50, 'uploads/fried_rice.jpg', TRUE),
('Iced Lemon Tea', 'Beverages', 'Refreshing lemon tea', 3.00, 'uploads/iced_lemon_tea.jpg', TRUE),
('Chocolate Cake', 'Desserts', 'Chocolate dessert cake', 6.00, 'uploads/chocolate_cake.jpg', TRUE),
('French Fries', 'Snacks', 'Crispy potato fries', 5.00, 'uploads/french_fries.jpg', TRUE);

INSERT INTO orders
(user_id, pickup_date, pickup_time, total_amount, status, special_notes)
VALUES
(2, '2027-01-02', '12:30:00', 19.00, 'Preparing', 'Less ice for lemon tea'),
(3, '2027-01-02', '13:00:00', 13.50, 'Pending', 'Extra cutlery please');

INSERT INTO order_items
(order_id, item_id, quantity, unit_price, subtotal)
VALUES
(1, 1, 2, 8.00, 16.00),
(1, 3, 1, 3.00, 3.00),
(2, 2, 1, 7.50, 7.50),
(2, 4, 1, 6.00, 6.00);

INSERT INTO reservations
(user_id, customer_name, customer_email, customer_phone, reservation_date, reservation_time, guest_count, special_requests, status)
VALUES
(2, 'John Tan', 'john@gmail.com', '01122334455', '2027-01-02', '19:00:00', 4, 'Window seat if available', 'Confirmed'),
(NULL, 'Alex Wong', 'alex@example.com', '01988776655', '2027-01-03', '20:00:00', 2, 'Birthday dinner', 'Pending');