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

    role ENUM('admin', 'customer', 'merchant')
        NOT NULL DEFAULT 'customer',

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

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_menu_price
        CHECK (price >= 0)
);


CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,

    pickup_code VARCHAR(20) UNIQUE,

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

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_order_total
        CHECK (total_amount >= 0),

    CONSTRAINT fk_orders_users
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

    CONSTRAINT chk_order_quantity
        CHECK (quantity > 0),

    CONSTRAINT chk_unit_price
        CHECK (unit_price >= 0),

    CONSTRAINT chk_subtotal
        CHECK (subtotal >= 0),

    CONSTRAINT fk_order_items_orders
        FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_order_items_menu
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

    status ENUM(
        'Pending',
        'Confirmed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_guest_count
        CHECK (guest_count > 0),

    CONSTRAINT fk_reservations_users
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);


INSERT INTO users
(full_name, email, password_hash, phone, role)
VALUES
(
    'Admin',
    'admin@example.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '0123456789',
    'admin'
),
(
    'John Tan',
    'john@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '01122334455',
    'customer'
),
(
    'Mary Lee',
    'mary@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '01233445566',
    'customer'
);


INSERT INTO menu_items
(name, category, description, price, image_path, is_available)
VALUES
('Classic Beef Burger', 'Burgers',
 'Juicy beef patty with fresh lettuce, tomato and special sauce.',
 18.90, 'images/burger.jpg', TRUE),
('Crispy Chicken Burger', 'Burgers',
 'Crispy chicken fillet with fresh vegetables and creamy sauce.',
 16.90, 'images/burger2.jpeg', TRUE),
('Italian Pepperoni Pizza', 'Pizza',
 'Classic pizza topped with mozzarella cheese and pepperoni.',
 25.90, 'images/pizza.jpg', TRUE),
('Margherita Pizza', 'Pizza',
 'Fresh tomatoes, mozzarella cheese and aromatic basil.',
 22.90, 'images/pizza2.jpeg', TRUE),
('Fresh Garden Salad', 'Salads',
 'A refreshing mix of seasonal vegetables and house dressing.',
 15.90, 'images/salad.jpg', TRUE),
('Grilled Chicken Salad', 'Salads',
 'Grilled chicken breast served with fresh greens.',
 19.90, 'images/salad2.jpeg', TRUE),
('Creamy Carbonara', 'Pasta',
 'Creamy pasta with parmesan cheese and a rich sauce.',
 21.90, 'images/pasta.jpg', TRUE),
('Tomato Seafood Pasta', 'Pasta',
 'Pasta with seafood and a delicious tomato sauce.',
 24.90, 'images/pasta2.jpeg', TRUE);


INSERT INTO orders
(user_id, pickup_code, pickup_date, pickup_time,
 total_amount, status, special_notes)
VALUES
(2, 'PK-0001', '2027-01-02', '12:30:00',
 63.70, 'Preparing', 'Extra sauce on the side'),
(3, 'PK-0002', '2027-01-02', '13:00:00',
 39.80, 'Pending', 'Extra cutlery please');


INSERT INTO order_items
(order_id, item_id, quantity, unit_price, subtotal)
VALUES
(1, 1, 2, 18.90, 37.80),
(1, 3, 1, 25.90, 25.90),
(2, 2, 1, 16.90, 16.90),
(2, 4, 1, 22.90, 22.90);


INSERT INTO reservations
(user_id, customer_name, customer_email, customer_phone,
 reservation_date, reservation_time, guest_count,
 special_requests, status)
VALUES
(2, 'John Tan', 'john@gmail.com', '01122334455',
 '2027-01-02', '19:00:00', 4,
 'Window seat if available', 'Confirmed'),

(NULL, 'Alex Wong', 'alex@example.com', '01988776655',
 '2027-01-03', '20:00:00', 2,
 'Birthday dinner', 'Pending');


SHOW TABLES;

SELECT * FROM users;
SELECT * FROM menu_items;
SELECT * FROM orders;
SELECT * FROM order_items;
SELECT * FROM reservations;
