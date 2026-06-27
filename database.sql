-- Guitar Cases Shop Database
-- Import via phpMyAdmin or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS guitar_cases CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guitar_cases;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    material VARCHAR(100),
    is_featured TINYINT(1) DEFAULT 0,
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('new', 'processing', 'shipped', 'completed') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO categories (name, slug, description) VALUES
('Электрогитара', 'electric', 'Чехлы для электрогитар всех форм'),
('Акустическая', 'acoustic', 'Защита для акустических гитар'),
('Бас-гитара', 'bass', 'Прочные чехлы для бас-гитары'),
('Классическая', 'classical', 'Мягкие чехлы для классических гитар');

INSERT INTO products (category_id, name, slug, description, price, image, material, is_featured, stock) VALUES
(1, 'ProGuard Electric Deluxe', 'proguard-electric-deluxe', 'Премиальный жёсткий чехол с внутренней бархатной подкладкой. Идеален для туров и перелётов. Встроенный отсек для аксессуаров.', 8990.00, 'photo-electric-deluxe.jpg', 'ABS пластик + бархат', 1, 15),
(1, 'Urban Soft Case Electric', 'urban-soft-electric', 'Лёгкий мягкий чехол с 15 мм пеной. Удобные рюкзачные лямки для городских музыкантов.', 3490.00, 'photo-urban-soft.jpg', 'Нейлон + пена', 1, 25),
(1, 'Flight Case Strat', 'flight-case-strat', 'Профессиональный flight case для Fender Stratocaster. Уголки из алюминия, замки TSA.', 12490.00, 'photo-flight-strat.jpg', 'Фанера + алюминий', 1, 8),
(2, 'Acoustic Guardian 41"', 'acoustic-guardian', 'Жёсткий чехол для дредноут 41". Гидрофобное покрытие, усиленные ручки.', 7590.00, 'photo-acoustic-guardian.jpg', 'Поликарбонат', 1, 12),
(2, 'Folk Soft Padded', 'folk-soft-padded', 'Мягкий чехол для folk/000 формы. Двойная молния, карман для медиаторов.', 2890.00, 'photo-folk-soft.jpg', 'Оксford 600D', 0, 30),
(3, 'Bass Armor Pro 4', 'bass-armor-pro', 'Усиленный чехол для 4-струнного баса. Extra padding на голове грифа.', 9490.00, 'photo-bass-armor.jpg', 'ABS + EVA пена', 1, 10),
(3, 'Bass Gig Bag Standard', 'bass-gig-standard', 'Классический gig bag для бас-гитары. Водоотталкивающая ткань.', 3990.00, 'photo-bass-gig.jpg', 'Polyester', 0, 20),
(4, 'Classica Velvet', 'classica-velvet', 'Изящный чехол для классической гитары 4/4. Натуральный бархат внутри.', 4590.00, 'photo-classica-velvet.jpg', 'Кожзам + бархат', 1, 18),
(4, 'Nylon Classic Light', 'nylon-classic-light', 'Ультралёгкий чехол для репетиций. Складной дизайн.', 1990.00, 'photo-nylon-classic.jpg', 'Nylon', 0, 35),
(1, 'Les Paul Hard Shell', 'les-paul-hard', 'Фирменный жёсткий чехол под форму Les Paul. Золотые застёжки.', 8290.00, 'photo-les-paul.jpg', 'ABS пластик', 0, 14),
(1, 'Telecaster Road Sleeve', 'telecaster-road-sleeve', 'Узкий чехол под Telecaster с усиленной зоной бриджа и мягким фиксатором грифа.', 5290.00, 'photo-urban-soft.jpg', 'Нейлон 900D + пена', 0, 16),
(1, 'Offset Guitar Vault', 'offset-guitar-vault', 'Жёсткий кофр для Jazzmaster и Jaguar с просторным карманом для ремня и кабелей.', 10990.00, 'photo-electric-deluxe.jpg', 'ABS-пластик + плюш', 1, 7),
(2, 'Jumbo Acoustic Shell', 'jumbo-acoustic-shell', 'Объёмный жёсткий чехол для jumbo-акустики с влагостойким корпусом и усиленными петлями.', 8190.00, 'photo-acoustic-guardian.jpg', 'Поликарбонат', 0, 9),
(2, 'Travel Acoustic Mini', 'travel-acoustic-mini', 'Компактный мягкий чехол для travel-гитар с лёгкой подкладкой и двумя наружными карманами.', 2490.00, 'photo-folk-soft.jpg', 'Oxford 600D', 0, 22),
(3, 'Bass Armor Pro 5', 'bass-armor-pro-5', 'Усиленный чехол для 5-струнного баса с увеличенной длиной и дополнительной защитой головы грифа.', 9990.00, 'photo-bass-armor.jpg', 'ABS + EVA пена', 1, 6),
(3, 'Bass Metro Lite', 'bass-metro-lite', 'Лёгкий городской gig bag для баса с мягкими лямками и светоотражающей полосой.', 4490.00, 'photo-bass-gig.jpg', 'Полиэстер + пена', 0, 18),
(4, 'Flamenco Guard', 'flamenco-guard', 'Чехол для фламенко-гитары с мягкой внутренней тканью и аккуратной посадкой корпуса.', 3890.00, 'photo-classica-velvet.jpg', 'Кожзам + велюр', 0, 13),
(4, 'Student Classic Eco', 'student-classic-eco', 'Доступный чехол для учеников музыкальных школ: лёгкий, прочный и удобный для ежедневных занятий.', 1590.00, 'photo-nylon-classic.jpg', 'Nylon 420D', 0, 40);
