CREATE DATABASE IF NOT EXISTS diploma_store DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE diploma_store;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (username, password, role) VALUES
('admin', '$2y$12$cQVxSj9IAyHHLP/bmxv4leZdTqnKvP8PWEyVvS1g0S2tH9Q9EFEZe', 'admin'),
('soldier', '$2y$12$NTR5tdr9QobJu/DsWxxkhO3ZOTqsvwDAda/diVCQpeGs6qnGFaY.a', 'user');

INSERT INTO products (name, price, description, image) VALUES
('Compliant Helmet Mk.II', 149.00, 'Rugged helmet for urban drills with ventilation slots.', 'https://images.pexels.com/photos/11186671/pexels-photo-11186671.jpeg?auto=compress&cs=tinysrgb&w=800'),
('Tactical Body Armor', 399.00, 'Lightweight armor with modular plates for trainees.', 'https://images.pexels.com/photos/1786721/pexels-photo-1786721.jpeg?auto=compress&cs=tinysrgb&w=800'),
('Access Kit: Pouches & Tools', 89.00, 'Accessory set with pouches for radios, medkit, and cables.', 'https://images.pexels.com/photos/3182550/pexels-photo-3182550.jpeg?auto=compress&cs=tinysrgb&w=800');

INSERT INTO reviews (product_id, user_id, content) VALUES
(1, 2, 'Comfortable helmet for indoor practice. Simple and sturdy.');
