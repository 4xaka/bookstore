-- ============================================
-- TASK 4: Online Bookstore Database Schema
-- Real-World Full Stack Project
-- ============================================

CREATE DATABASE IF NOT EXISTS bookstore_db;
USE bookstore_db;

-- Users table (extends from Task 3)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    profile_pic VARCHAR(255) DEFAULT 'assets/uploads/default-avatar.png',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Books table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    stock INT DEFAULT 0,
    pages INT,
    publisher VARCHAR(100),
    publish_year YEAR,
    language VARCHAR(50) DEFAULT 'English',
    description TEXT,
    image VARCHAR(255),
    rating DECIMAL(2,1) DEFAULT 0.0,
    total_reviews INT DEFAULT 0,
    status ENUM('available', 'out_of_stock', 'coming_soon') DEFAULT 'available',
    featured BOOLEAN DEFAULT FALSE,
    bestseller BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address TEXT NOT NULL,
    payment_method ENUM('cod', 'card', 'upi', 'wallet') NOT NULL,
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_cost DECIMAL(10,2) DEFAULT 0.00,
    discount DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wishlist table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist_item (user_id, book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (book_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================
CREATE INDEX idx_books_category ON books(category_id);
CREATE INDEX idx_books_price ON books(price);
CREATE INDEX idx_books_featured ON books(featured);
CREATE INDEX idx_books_bestseller ON books(bestseller);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(order_status);
CREATE INDEX idx_order_items_order ON order_items(order_id);
CREATE INDEX idx_order_items_book ON order_items(book_id);
CREATE INDEX idx_reviews_book ON reviews(book_id);

-- ============================================
-- SAMPLE DATA
-- ============================================

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@bookstore.com', '$2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK', 'admin');

-- Sample categories
INSERT INTO categories (name, description) VALUES 
('Fiction', 'Fictional stories and novels'),
('Non-Fiction', 'Real-life stories and educational books'),
('Technology', 'Programming, AI, and tech books'),
('Business', 'Business and entrepreneurship'),
('Self-Help', 'Personal development and motivation'),
('Science', 'Scientific discoveries and research'),
('History', 'Historical events and biographies'),
('Children', 'Books for kids and young readers');

-- Sample books
INSERT INTO books (title, author, category_id, isbn, price, original_price, stock, pages, publisher, publish_year, description, rating, total_reviews, featured, bestseller) VALUES 
('The Great Gatsby', 'F. Scott Fitzgerald', 1, '978-0743273565', 299.00, 399.00, 50, 180, 'Scribner', 1925, 'A classic American novel set in the Jazz Age', 4.5, 1250, TRUE, TRUE),
('Clean Code', 'Robert C. Martin', 3, '978-0132350884', 799.00, 999.00, 30, 464, 'Prentice Hall', 2008, 'A Handbook of Agile Software Craftsmanship', 4.7, 890, TRUE, TRUE),
('Atomic Habits', 'James Clear', 5, '978-0735211292', 499.00, 599.00, 100, 320, 'Avery', 2018, 'An Easy & Proven Way to Build Good Habits', 4.8, 2340, TRUE, TRUE),
('Sapiens', 'Yuval Noah Harari', 2, '978-0062316110', 599.00, 699.00, 45, 443, 'Harper', 2015, 'A Brief History of Humankind', 4.6, 1890, TRUE, FALSE),
('Think and Grow Rich', 'Napoleon Hill', 4, '978-1585424337', 199.00, 299.00, 80, 238, 'Ralston Society', 1937, 'Classic book on success principles', 4.4, 567, FALSE, TRUE),
('Harry Potter and the Sorcerer Stone', 'J.K. Rowling', 8, '978-0590353427', 399.00, 499.00, 60, 309, 'Scholastic', 1997, 'The beginning of the magical journey', 4.9, 5670, TRUE, TRUE),
('The Lean Startup', 'Eric Ries', 4, '978-0307887894', 450.00, 550.00, 40, 336, 'Crown Business', 2011, 'How Today Constant Innovation Creates Success', 4.3, 890, FALSE, FALSE),
('Brief History of Time', 'Stephen Hawking', 6, '978-0553380163', 350.00, 450.00, 25, 212, 'Bantam', 1988, 'From Big Bang to Black Holes', 4.5, 1120, FALSE, FALSE);

-- Sample orders (for testing)
INSERT INTO orders (user_id, order_number, total_amount, shipping_address, payment_method, payment_status, order_status, shipping_cost) VALUES 
(1, 'ORD-2026-00001', 1098.00, '123 Main St, City, State - 123456', 'cod', 'pending', 'confirmed', 50.00);

INSERT INTO order_items (order_id, book_id, quantity, price, subtotal) VALUES 
(1, 1, 2, 299.00, 598.00),
(1, 5, 1, 199.00, 199.00);
