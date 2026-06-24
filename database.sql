CREATE DATABASE IF NOT EXISTS commercial DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE commercial;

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

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product_wish (user_id, product_id)
) ENGINE=InnoDB;

INSERT INTO users (username, password, role) VALUES
('admin', '$2y$12$cQVxSj9IAyHHLP/bmxv4leZdTqnKvP8PWEyVvS1g0S2tH9Q9EFEZe', 'admin'),
('soldier', '$2y$12$NTR5tdr9QobJu/DsWxxkhO3ZOTqsvwDAda/diVCQpeGs6qnGFaY.a', 'user');

INSERT INTO products (name, price, description, image) VALUES
('Тактический шлем Mk.II', 149.00, 'Прочный шлем для городских учений с вентиляционными отверстиями.', 'https://via.placeholder.com/800x600?text=Tactical+Helmet'),
('Тактическая броня туловища', 399.00, 'Легкая броня с модульными пластинами для обучения.', 'https://via.placeholder.com/800x600?text=Body+Armor'),
('Набор доступа: сумки и инструменты', 89.00, 'Набор аксессуаров с сумками для радиостанций, медикаментов и кабелей.', 'https://via.placeholder.com/800x600?text=Tactical+Kit'),
('Тактические боевые перчатки', 59.00, 'Усиленные перчатки с хватом для тактических операций.', 'https://via.placeholder.com/800x600?text=Combat+Gloves'),
('Профессиональные боевые сапоги', 189.00, 'Прочные сапоги для полевых тренировок и операций.', 'https://via.placeholder.com/800x600?text=Combat+Boots'),
('Тактический рюкзак 40л', 129.00, 'Вместительный рюкзак с несколькими отделениями для оборудования.', 'https://via.placeholder.com/800x600?text=Tactical+Backpack'),
('Нагрудный разгрузочный жилет', 179.00, 'Модульный нагрудный носитель для тактического снаряжения и магазинов.', 'https://via.placeholder.com/800x600?text=Chest+Rig'),
('Боевые брюки мультикам', 99.00, 'Удобные тактические брюки с грузовыми карманами.', 'https://via.placeholder.com/800x600?text=Combat+Trousers'),
('Медицинский аварийный набор', 49.00, 'Полный набор первой помощи для полевых операций.', 'https://via.placeholder.com/800x600?text=Medical+Kit'),
('Ночные тактические очки', 249.00, 'Продвинутые очки с системой тактического крепления.', 'https://via.placeholder.com/800x600?text=Night+Vision'),
('Профессиональная система кобуры', 69.00, 'Кобура с быстрым доступом для безопасного ношения оборудования.', 'https://via.placeholder.com/800x600?text=Holster'),
('Легкая боевая рубашка', 79.00, 'Дышащая рубашка, разработанная для активных операций.', 'https://via.placeholder.com/800x600?text=Combat+Shirt'),
('Тактические наколенники', 45.00, 'Защитные наколенники для тактических операций и тренировок.', 'https://via.placeholder.com/800x600?text=Knee+Pads'),
('Боевые налокотники', 45.00, 'Усиленная защита локтей для активной службы.', 'https://via.placeholder.com/800x600?text=Elbow+Pads'),
('Тактический жилет-переноска', 159.00, 'Модульная система жилета для хранения боеприпасов и снаряжения.', 'https://via.placeholder.com/800x600?text=Tactical+Vest'),
('Боевая полевая куртка', 199.00, 'Водоустойчивая куртка с тактическими карманами.', 'https://via.placeholder.com/800x600?text=Combat+Jacket'),
('Система тактического ремня', 49.00, 'Прочный ремень для ношения тактического оборудования.', 'https://via.placeholder.com/800x600?text=Tactical+Belt'),
('Зимние боевые перчатки', 75.00, 'Утепленные перчатки для операций в холодную погоду.', 'https://via.placeholder.com/800x600?text=Winter+Gloves'),
('Система переноски для гидратации', 39.00, 'Легкий гидрационный рюкзак с трубчатой системой.', 'https://via.placeholder.com/800x600?text=Hydration+Pack'),
('Тактическая дренажная сумка', 29.00, 'Сумка с быстрым доступом для хранения магазинов и снаряжения.', 'https://via.placeholder.com/800x600?text=Dump+Pouch'),
('Тактический держатель магазина', 35.00, 'Многомагазинный держатель для быстрой перезарядки.', 'https://via.placeholder.com/800x600?text=Magazine+Holder'),
('Профессиональный боевой нож', 85.00, 'Высокачественный боевой нож с чехлом в комплекте.', 'https://via.placeholder.com/800x600?text=Combat+Knife'),
('Браслет для выживания из паракорда', 25.00, 'Браслет из паракорда для чрезвычайных ситуаций с инструментами для выживания.', 'https://via.placeholder.com/800x600?text=Paracord'),
('Тактический светодиодный фонарик', 55.00, 'Яркий тактический фонарик с системой крепления.', 'https://via.placeholder.com/800x600?text=Tactical+Flashlight'),
('Навигационный боевой компас', 35.00, 'Профессиональный компас для навигации в полевых условиях.', 'https://via.placeholder.com/800x600?text=Compass'),
('Военные тактические часы', 95.00, 'Прочные часы с тактическими функциями и секундомером.', 'https://via.placeholder.com/800x600?text=Tactical+Watch'),
('Вкладыш боевого шлема', 29.00, 'Удобный вкладыш для смягчения и подгонки шлема.', 'https://via.placeholder.com/800x600?text=Helmet+Liner'),
('Тактическая защитная маска', 39.00, 'Дышащая маска для защиты от пыли и погодных условий.', 'https://via.placeholder.com/800x600?text=Face+Mask'),
('Боевая защита глаз', 55.00, 'Защита глаз с баллистическим рейтингом для тактического использования.', 'https://via.placeholder.com/800x600?text=Eye+Protection'),
('Тактическая защита ушей', 65.00, 'Электронные наушники с тактической коммуникацией.', 'https://via.placeholder.com/800x600?text=Ear+Protection');

INSERT INTO reviews (product_id, user_id, content) VALUES
(1, 2, 'Удобный шлем для внутренней тренировки. Простой и надежный.');
