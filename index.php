<?php
require_once 'includes/config.php';

$pageTitle = 'Главная';

try {
    $db = getDB();
    $featured = $db->query('
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.is_featured = 1
        ORDER BY p.id
        LIMIT 6
    ')->fetchAll();

    $categories = $db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
    $productCount = (int)$db->query('SELECT COUNT(*) FROM products')->fetchColumn();
} catch (PDOException $e) {
    $featured = [];
    $categories = [];
    $productCount = 16;
    $dbError = true;
}

require_once 'includes/header.php';
?>

<?php if (!empty($dbError)): ?>
<section class="alert-banner">
    <div class="container">
        <p>⚠ База данных не подключена. Запустите MySQL в XAMPP и импортируйте <code>sql/database.sql</code> через phpMyAdmin.</p>
    </div>
</section>
<?php endif; ?>

<section class="hero">
    <div class="hero-bg"></div>
    <div class="container hero-content">
        <div class="hero-text">
            <span class="hero-label">Премиум защита для вашей гитары</span>
            <h1 class="hero-title">Чехлы, которым<br><em>доверяют музыканты</em></h1>
            <p class="hero-desc">От мягких gig bag до профессиональных flight case — найдите идеальную защиту для вашего инструмента.</p>
            <div class="hero-actions">
                <a href="catalog.php" class="btn btn-primary">Смотреть каталог</a>
                <a href="about.php" class="btn btn-outline">Узнать больше</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card">
                <div class="hero-card-glow"></div>
                <div class="hero-card-inner">
                    <div class="guitar-silhouette"></div>
                    <div class="hero-stats">
                        <div class="stat">
                            <span class="stat-num">500+</span>
                            <span class="stat-label">Довольных клиентов</span>
                        </div>
                        <div class="stat">
                            <span class="stat-num"><?= (int)$productCount ?></span>
                            <span class="stat-label">Моделей в каталоге</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <span>Листайте вниз</span>
        <div class="scroll-line"></div>
    </div>
</section>

<section class="section categories-section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Категории</span>
            <h2 class="section-title">Выберите тип гитары</h2>
        </div>
        <div class="categories-grid">
            <?php
            $icons = ['electric' => '⚡', 'acoustic' => '🎸', 'bass' => '🎵', 'classical' => '🎻'];
            foreach ($categories as $cat):
            ?>
            <a href="catalog.php?category=<?= e($cat['slug']) ?>" class="category-card">
                <span class="category-icon"><?= $icons[$cat['slug']] ?? '♪' ?></span>
                <h3><?= e($cat['name']) ?></h3>
                <p><?= e($cat['description']) ?></p>
                <span class="category-arrow">→</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section featured-section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Популярное</span>
            <h2 class="section-title">Хиты продаж</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($featured as $product): ?>
            <article class="product-card">
                <a href="product.php?slug=<?= e($product['slug']) ?>" class="product-image">
                    <img src="<?= e(getProductImage($product['image'])) ?>" alt="<?= e($product['name']) ?>">
                    <span class="product-badge"><?= e($product['category_name']) ?></span>
                </a>
                <div class="product-info">
                    <span class="product-material"><?= e($product['material']) ?></span>
                    <h3><a href="product.php?slug=<?= e($product['slug']) ?>"><?= e($product['name']) ?></a></h3>
                    <div class="product-footer">
                        <span class="product-price"><?= formatPrice((float)$product['price']) ?></span>
                        <form action="cart.php" method="post" class="add-form">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                            <button type="submit" class="btn-add" title="В корзину">+</button>
                        </form>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="section-cta">
            <a href="catalog.php" class="btn btn-secondary">Весь каталог →</a>
        </div>
    </div>
</section>

<section class="section features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature">
                <div class="feature-icon">🛡️</div>
                <h3>Надёжная защита</h3>
                <p>Ударопрочные материалы и многослойная амортизация для безопасной транспортировки.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">🚚</div>
                <h3>Быстрая доставка</h3>
                <p>Отправка в день заказа по Москве. Доставка по России за 2–5 дней.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">↩️</div>
                <h3>Гарантия 2 года</h3>
                <p>На все чехлы распространяется официальная гарантия производителя.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">💬</div>
                <h3>Консультация</h3>
                <p>Поможем подобрать чехол под вашу модель гитары бесплатно.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
