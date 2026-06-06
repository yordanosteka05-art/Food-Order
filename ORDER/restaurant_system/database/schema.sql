-- Restaurant Management System Database Schema
-- Enhanced version with all required features

-- Create database
CREATE DATABASE IF NOT EXISTS restaurant_management;
USE restaurant_management;

-- Categories table for menu organization
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Menu items table
CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Order statuses table
CREATE TABLE order_statuses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    status_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default order statuses
INSERT INTO order_statuses (status_name, description) VALUES
('pending', 'Order placed, waiting for confirmation'),
('confirmed', 'Order confirmed by admin'),
('preparing', 'Kitchen is preparing the order'),
('ready', 'Order is ready for pickup/delivery'),
('delivered', 'Order has been delivered'),
('cancelled', 'Order has been cancelled');

-- Tables for dine-in orders
CREATE TABLE tables (
    id INT PRIMARY KEY AUTO_INCREMENT,
    table_number VARCHAR(10) NOT NULL UNIQUE,
    capacity INT DEFAULT 4,
    is_occupied BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table with enhanced fields
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_code VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20),
    customer_father_name VARCHAR(255),
    delivery_address TEXT,
    table_id INT,
    order_type ENUM('delivery', 'dine_in', 'pickup') NOT NULL,
    status_id INT DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    notes TEXT,
    food_code VARCHAR(10), -- Unique code for each order type
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (status_id) REFERENCES order_statuses(id),
    FOREIGN KEY (table_id) REFERENCES tables(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Appetizers', 'Starters and small plates'),
('Main Courses', 'Primary dishes'),
('Desserts', 'Sweet treats and desserts'),
('Beverages', 'Drinks and refreshments'),
('Sides', 'Accompaniments and sides');

-- Insert sample menu items
INSERT INTO menu_items (name, description, price, category_id, is_available) VALUES
('Caesar Salad', 'Fresh romaine lettuce with caesar dressing, croutons, and parmesan', 12.99, 1, TRUE),
('Chicken Wings', 'Crispy chicken wings with buffalo sauce', 14.99, 1, TRUE),
('Grilled Salmon', 'Fresh Atlantic salmon with herbs and lemon', 24.99, 2, TRUE),
('Beef Burger', 'Juicy beef patty with cheese, lettuce, and tomato', 16.99, 2, TRUE),
('Chocolate Cake', 'Rich chocolate cake with vanilla frosting', 8.99, 3, TRUE),
('Ice Cream Sundae', 'Vanilla ice cream with chocolate syrup and nuts', 6.99, 3, TRUE),
('Cola', 'Classic cola drink', 2.99, 4, TRUE),
('Fresh Orange Juice', 'Freshly squeezed orange juice', 4.99, 4, TRUE),
('French Fries', 'Crispy golden french fries', 5.99, 5, TRUE),
('Garlic Bread', 'Toasted bread with garlic butter', 7.99, 5, TRUE);

-- Insert sample tables
INSERT INTO tables (table_number, capacity) VALUES
('T01', 2), ('T02', 2), ('T03', 4), ('T04', 4), ('T05', 6), ('T06', 6),
('T07', 8), ('T08', 8), ('T09', 2), ('T10', 4);

-- Create indexes for better performance
CREATE INDEX idx_orders_status ON orders(status_id);
CREATE INDEX idx_orders_type ON orders(order_type);
CREATE INDEX idx_orders_created ON orders(created_at);
CREATE INDEX idx_menu_items_category ON menu_items(category_id);
CREATE INDEX idx_order_items_order ON order_items(order_id);