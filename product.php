<?php
require_once 'includes/config.php';

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    header('Location: catalog.php');
    exit;
}

try {
    $db = getDB();
    $stmt = $db->prepare('
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.slug = ?
    ');
    $stmt->execute([$slug]);
    $product = $stmt->fetch();

    if (!$product) {
        header('Location: catalog.php');
        exit;
    }

    $related = $db->prepare('
        SELECT p.*, c.name AS category_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = ? AND p.id != ?
        LIMIT 3
    ');
    $related->execute([$product['category_id'], $product['id']]);
    $relatedProducts = $related->fetchAll();
} catch (PDOException $e) {
    header('Location: catalog.php');
    exit;
}

$pageTitle = $product['name'];
$added = isset($_GET['added']);

require_once 'includes/header.php';
?>

<section class="section product-page">
    <div class="container">
        <?php if ($added): ?>
        <div class="toast toast-success">✓ Товар добавлен в корзину!</div>
        <?php endif; ?>

        <nav class="breadcrumb">
            <a href="index.php">Главная</a> /
            <a href="catalog.php">Каталог</a> /
            <a href="catalog.php?category=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a> /
            <span><?= e($product['name']) ?></span>
        </nav>

        <div class="product-detail">
            <div class="product-detail-image">
                <img src="<?= e(getProductImage($product['image'])) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <div class="product-detail-info">
                <span class="product-detail-category"><?= e($product['category_name']) ?></span>
                <h1><?= e($product['name']) ?></h1>
                <p class="product-detail-desc"><?= e($product['description']) ?></p>

                <div class="product-specs">
                    <div class="spec">
                        <span class="spec-label">Материал</span>
                        <span class="spec-value"><?= e($product['material']) ?></span>
                    </div>
                    <div class="spec">
                        <span class="spec-label">Наличие</span>
                        <span class="spec-value <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                            <?= $product['stock'] > 0 ? 'В наличии (' . (int)$product['stock'] . ' шт.)' : 'Нет в наличии' ?>
                        </span>
                    </div>
                </div>

                <div class="product-detail-price"><?= formatPrice((float)$product['price']) ?></div>

                <div class="product-benefits">
                    <div>
                        <strong>Посадка</strong>
                        <span><?= e($product['category_name']) ?>, стандартный корпус</span>
                    </div>
                    <div>
                        <strong>Защита</strong>
                        <span>Амортизация, усиленная ручка, карман для аксессуаров</span>
                    </div>
                    <div>
                        <strong>Доставка</strong>
                        <span>По Москве сегодня, по России от 2 дней</span>
                    </div>
                </div>

                <?php if ($product['stock'] > 0): ?>
                <form action="cart.php" method="post" class="product-buy-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="hidden" name="slug" value="<?= e($product['slug']) ?>">
                    <div class="quantity-control">
                        <label for="qty">Количество:</label>
                        <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Добавить в корзину</button>
                </form>
                <?php else: ?>
                <button class="btn btn-disabled btn-lg" disabled>Нет в наличии</button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($relatedProducts)): ?>
        <div class="related-section">
            <h2>Похожие товары</h2>
            <div class="products-grid products-grid-sm">
                <?php foreach ($relatedProducts as $rp): ?>
                <article class="product-card">
                    <a href="product.php?slug=<?= e($rp['slug']) ?>" class="product-image">
                        <img src="<?= e(getProductImage($rp['image'])) ?>" alt="<?= e($rp['name']) ?>">
                    </a>
                    <div class="product-info">
                        <h3><a href="product.php?slug=<?= e($rp['slug']) ?>"><?= e($rp['name']) ?></a></h3>
                        <span class="product-price"><?= formatPrice((float)$rp['price']) ?></span>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
