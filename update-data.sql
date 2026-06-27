SET NAMES utf8mb4;
USE guitar_cases;

UPDATE categories SET
    name = 'Электрогитара',
    description = 'Чехлы для электрогитар всех форм — Strat, Tele, Les Paul'
WHERE slug = 'electric';

UPDATE categories SET
    name = 'Акустическая',
    description = 'Надёжная защита для акустических и folk-гитар'
WHERE slug = 'acoustic';

UPDATE categories SET
    name = 'Бас-гитара',
    description = 'Прочные чехлы для 4- и 5-струнных бас-гитар'
WHERE slug = 'bass';

UPDATE categories SET
    name = 'Классическая',
    description = 'Изящные чехлы для классических гитар 4/4'
WHERE slug = 'classical';

UPDATE products SET
    name = 'ProGuard Electric Deluxe',
    description = 'Премиальный жёсткий чехол с бархатной подкладкой и отсеком для аксессуаров. Усиленные углы, надёжные застёжки. Идеален для концертов и перелётов — ваш инструмент будет в полной безопасности.',
    material = 'ABS-пластик + бархат',
    image = 'photo-electric-deluxe.jpg'
WHERE slug = 'proguard-electric-deluxe';

UPDATE products SET
    name = 'Urban Soft Case Electric',
    description = 'Лёгкий мягкий чехол с 15 мм амортизационной пеной. Рюкзачные лямки, карман для медиаторов и кабеля. Отличный выбор для репетиций и поездок по городу.',
    material = 'Нейлон 600D + EVA-пена',
    image = 'photo-urban-soft.jpg'
WHERE slug = 'urban-soft-electric';

UPDATE products SET
    name = 'Flight Case Strat',
    description = 'Профессиональный flight case под форму Stratocaster. Алюминиевые уголки, замки TSA, колёса для транспортировки. Используют туровые музыканты по всему миру.',
    material = 'Фанера + алюминий',
    image = 'photo-flight-strat.jpg'
WHERE slug = 'flight-case-strat';

UPDATE products SET
    name = 'Acoustic Guardian 41"',
    description = 'Жёсткий чехол для дредноут 41 дюйм. Гидрофобное покрытие защищает от дождя, усиленные ручки выдерживают тяжёлые нагрузки. Подходит для Martin, Taylor, Gibson.',
    material = 'Поликарбонат + пена',
    image = 'photo-acoustic-guardian.jpg'
WHERE slug = 'acoustic-guardian';

UPDATE products SET
    name = 'Folk Soft Padded',
    description = 'Мягкий чехол для folk и 000 формы. Двойная молния, 10 мм padding, внешний карман. Лёгкий и компактный — удобно носить на плече.',
    material = 'Oxford 600D',
    image = 'photo-folk-soft.jpg'
WHERE slug = 'folk-soft-padded';

UPDATE products SET
    name = 'Bass Armor Pro 4',
    description = 'Усиленный жёсткий чехол для 4-струнного баса. Дополнительная амортизация на голове грифа, внутренний ремень фиксации. Выдерживает экстремальные нагрузки.',
    material = 'ABS + EVA-пена 20мм',
    image = 'photo-bass-armor.jpg'
WHERE slug = 'bass-armor-pro';

UPDATE products SET
    name = 'Bass Gig Bag Standard',
    description = 'Классический gig bag для бас-гитары. Водоотталкивающая ткань, 12 мм padding, два наружных кармана. Оптимальное соотношение цены и качества.',
    material = 'Полиэстер + пена',
    image = 'photo-bass-gig.jpg'
WHERE slug = 'bass-gig-standard';

UPDATE products SET
    name = 'Classica Velvet',
    description = 'Изящный чехол для классической гитары 4/4. Натуральный бархат внутри, кожзам снаружи, золотая фурнитура. Элегантный вид и бережная защита лака.',
    material = 'Кожзам + натуральный бархат',
    image = 'photo-classica-velvet.jpg'
WHERE slug = 'classica-velvet';

UPDATE products SET
    name = 'Nylon Classic Light',
    description = 'Ультралёгкий чехол для репетиций и домашнего хранения. Складной дизайн — помещается в рюкзак. 5 мм padding от пыли и мелких ударов.',
    material = 'Nylon 420D',
    image = 'photo-nylon-classic.jpg'
WHERE slug = 'nylon-classic-light';

UPDATE products SET
    name = 'Les Paul Hard Shell',
    description = 'Фирменный жёсткий чехол под форму Les Paul. Точная посадка, золотые застёжки, бархатная подкладка цвета бордо. Премиальный вид и надёжная защита.',
    material = 'ABS-пластик + бархат',
    image = 'photo-les-paul.jpg'
WHERE slug = 'les-paul-hard';


INSERT INTO products (category_id, name, slug, description, price, image, material, is_featured, stock) VALUES
((SELECT id FROM categories WHERE slug = 'electric'), 'Telecaster Road Sleeve', 'telecaster-road-sleeve', 'Узкий чехол под Telecaster с усиленной зоной бриджа и мягким фиксатором грифа.', 5290.00, 'photo-urban-soft.jpg', 'Нейлон 900D + пена', 0, 16),
((SELECT id FROM categories WHERE slug = 'electric'), 'Offset Guitar Vault', 'offset-guitar-vault', 'Жёсткий кофр для Jazzmaster и Jaguar с просторным карманом для ремня и кабелей.', 10990.00, 'photo-electric-deluxe.jpg', 'ABS-пластик + плюш', 1, 7),
((SELECT id FROM categories WHERE slug = 'acoustic'), 'Jumbo Acoustic Shell', 'jumbo-acoustic-shell', 'Объёмный жёсткий чехол для jumbo-акустики с влагостойким корпусом и усиленными петлями.', 8190.00, 'photo-acoustic-guardian.jpg', 'Поликарбонат', 0, 9),
((SELECT id FROM categories WHERE slug = 'acoustic'), 'Travel Acoustic Mini', 'travel-acoustic-mini', 'Компактный мягкий чехол для travel-гитар с лёгкой подкладкой и двумя наружными карманами.', 2490.00, 'photo-folk-soft.jpg', 'Oxford 600D', 0, 22),
((SELECT id FROM categories WHERE slug = 'bass'), 'Bass Armor Pro 5', 'bass-armor-pro-5', 'Усиленный чехол для 5-струнного баса с увеличенной длиной и дополнительной защитой головы грифа.', 9990.00, 'photo-bass-armor.jpg', 'ABS + EVA пена', 1, 6),
((SELECT id FROM categories WHERE slug = 'bass'), 'Bass Metro Lite', 'bass-metro-lite', 'Лёгкий городской gig bag для баса с мягкими лямками и светоотражающей полосой.', 4490.00, 'photo-bass-gig.jpg', 'Полиэстер + пена', 0, 18),
((SELECT id FROM categories WHERE slug = 'classical'), 'Flamenco Guard', 'flamenco-guard', 'Чехол для фламенко-гитары с мягкой внутренней тканью и аккуратной посадкой корпуса.', 3890.00, 'photo-classica-velvet.jpg', 'Кожзам + велюр', 0, 13),
((SELECT id FROM categories WHERE slug = 'classical'), 'Student Classic Eco', 'student-classic-eco', 'Доступный чехол для учеников музыкальных школ: лёгкий, прочный и удобный для ежедневных занятий.', 1590.00, 'photo-nylon-classic.jpg', 'Nylon 420D', 0, 40)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    description = VALUES(description),
    price = VALUES(price),
    image = VALUES(image),
    material = VALUES(material),
    is_featured = VALUES(is_featured),
    stock = VALUES(stock);


-- photo-real-image-refresh
UPDATE products SET image = CASE slug
    WHEN 'proguard-electric-deluxe' THEN 'photo-electric-deluxe.jpg'
    WHEN 'urban-soft-electric' THEN 'photo-urban-soft.jpg'
    WHEN 'flight-case-strat' THEN 'photo-flight-strat.jpg'
    WHEN 'acoustic-guardian' THEN 'photo-acoustic-guardian.jpg'
    WHEN 'folk-soft-padded' THEN 'photo-folk-soft.jpg'
    WHEN 'bass-armor-pro' THEN 'photo-bass-armor.jpg'
    WHEN 'bass-gig-standard' THEN 'photo-bass-gig.jpg'
    WHEN 'classica-velvet' THEN 'photo-classica-velvet.jpg'
    WHEN 'nylon-classic-light' THEN 'photo-nylon-classic.jpg'
    WHEN 'les-paul-hard' THEN 'photo-les-paul.jpg'
    WHEN 'telecaster-road-sleeve' THEN 'photo-urban-soft.jpg'
    WHEN 'offset-guitar-vault' THEN 'photo-electric-deluxe.jpg'
    WHEN 'jumbo-acoustic-shell' THEN 'photo-acoustic-guardian.jpg'
    WHEN 'travel-acoustic-mini' THEN 'photo-folk-soft.jpg'
    WHEN 'bass-armor-pro-5' THEN 'photo-bass-armor.jpg'
    WHEN 'bass-metro-lite' THEN 'photo-bass-gig.jpg'
    WHEN 'flamenco-guard' THEN 'photo-classica-velvet.jpg'
    WHEN 'student-classic-eco' THEN 'photo-nylon-classic.jpg'
    ELSE image
END
WHERE slug IN ('proguard-electric-deluxe', 'urban-soft-electric', 'flight-case-strat', 'acoustic-guardian', 'folk-soft-padded', 'bass-armor-pro', 'bass-gig-standard', 'classica-velvet', 'nylon-classic-light', 'les-paul-hard', 'telecaster-road-sleeve', 'offset-guitar-vault', 'jumbo-acoustic-shell', 'travel-acoustic-mini', 'bass-armor-pro-5', 'bass-metro-lite', 'flamenco-guard', 'student-classic-eco');
