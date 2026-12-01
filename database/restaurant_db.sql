-- Database for Green Plate Restaurant
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- menu items table
CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);

-- reservations table
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests INT NOT NULL
);

-- contact messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample menu data
INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Vegetable Soup', 'Starters', 'Warm soup made with fresh vegetables.', 3.50, 'soup.png'),
('Fresh Salad', 'Starters', 'Lettuce, tomato, cucumber and onion.', 4.00, 'salad.png'),
('Grilled Chicken', 'Main Course', 'Grilled chicken served with chips.', 9.50, 'chicken.png'),
('Beef Burger', 'Main Course', 'Beef burger with cheese and vegetables.', 7.00, 'burger.png'),
('Vegetable Pizza', 'Main Course', 'Pizza with cheese, peppers and olives.', 8.50, 'pizza.png'),
('Chocolate Cake', 'Desserts', 'A soft slice of chocolate cake.', 4.50, 'cake.png'),
('Ice Cream', 'Desserts', 'Three scoops of mixed ice cream.', 3.00, 'icecream.png'),
('Orange Juice', 'Drinks', 'Freshly squeezed orange juice.', 2.50, 'juice.png'),
('Coffee', 'Drinks', 'A hot cup of coffee.', 2.00, 'coffee.png');
