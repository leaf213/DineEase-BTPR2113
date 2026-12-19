CREATE DATABASE IF NOT EXISTS food_preorder_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE food_preorder_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('Admin', 'Customer') DEFAULT 'Customer',
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE menu_items (
    menu_item_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    availability BOOLEAN DEFAULT TRUE,

    FOREIGN KEY (category_id)
    REFERENCES categories(category_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    order_status ENUM(
        'Pending',
        'Confirmed',
        'Preparing',
        'Ready for Collection',
        'Collected',
        'Cancelled'
    ) DEFAULT 'Pending',
    collection_time DATETIME NOT NULL,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (order_id)
    REFERENCES orders(order_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    FOREIGN KEY (menu_item_id)
    REFERENCES menu_items(menu_item_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

INSERT INTO users
(name, email, password, phone, role)
VALUES
('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0123456789', 'Admin'),
('John Tan', 'john@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01122334455', 'Customer'),
('Mary Lee', 'mary@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01233445566', 'Customer');

INSERT INTO categories
(category_name, description)
VALUES
('Main Course', 'Main food dishes'),
('Beverages', 'Drinks and beverages'),
('Desserts', 'Sweet food and desserts'),
('Snacks', 'Light meals and snacks');

INSERT INTO menu_items
(category_id, item_name, description, price, image,availability)
VALUES
(1, 'Chicken Rice', 'Steamed chicken with rice', 8.00, 'upload/chicken_rice.jpg', TRUE),
(1, 'Fried Rice', 'Chinese-style fried rice', 7.50, 'upload/fried_rice.jpg', TRUE),
(2, 'Iced Lemon Tea', 'Refreshing lemon tea', 3.00, 'upload/iced_lemon_tea.jpg', TRUE),
(3, 'Chocolate Cake', 'Chocolate dessert cake', 6.00, 'upload/chocolate_cake.jpg', TRUE),
(4, 'French Fries', 'Crispy potato fries', 5.00, 'upload/french_fries.jpg', TRUE);

INSERT INTO orders
(user_id, total_amount, order_status, collection_time)
VALUES
(2, 19.00, 'Confirmed', '2027-01-02 12:30:00'),
(3, 13.50, 'Pending', '2027-01-02 13:00:00');

INSERT INTO order_items
(order_id, menu_item_id, quantity, unit_price, subtotal)
VALUES
(1, 1, 2, 8.00, 16.00),
(1, 3, 1, 3.00, 3.00),
(2, 2, 1, 7.50, 7.50),
(2, 4, 1, 6.00, 6.00);
