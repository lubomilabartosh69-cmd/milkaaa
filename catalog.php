<?php
require_once 'includes/config.php';

$pageTitle = 'Каталог';
$categoryFilter = $_GET['category'] ?? '';
$search = trim($_GET['search'] ?? '');
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? max(0, (float)$_GET['min_price']) : '';
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? max(0, (float)$_GET['max_price']) : '';
$inStock = isset($_GET['in_stock']);
$sort = $_GET['sort'] ?? 'name';

$sortOptions = [
    'name' => 'По названию',
    'price_asc' => 'Сначала дешевле',
    'price_desc' => 'Сначала дороже',
    'stock' => 'Больше в наличии',
    'featured' => 'Популярные сначала',
];

if (!array_key_exists($sort, $sortOptions)) {
    $sort = 'name';
}

function catalogUrl(array $overrides = []): string
{
    $query = [
        'category' => $_GET['category'] ?? '',
        'search' => $_GET['search'] ?? '',
        'min_price' => $_GET['min_price'] ?? '',
        'max_price' => $_GET['max_price'] ?? '',
        'sort' => $_GET['sort'] ?? '',
    ];

    if (isset($_GET['in_stock'])) {
        $query['in_stock'] = '1';
    }

    foreach ($overrides as $key => $value) {
        if ($value === null) {
            unset($query[$key]);
        } else {
            $query[$key] = $value;
        }
    }

    $query = array_filter($query, static fn($value) => $value !== '' && $value !== null);
    return 'catalog.php' . ($query ? '?' . http_build_query($query) : '');
}

try {
    $db = getDB();

    $sql = '
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE 1=1
    ';
    $params = [];

    if ($categoryFilter) {
        $sql .= ' AND c.slug = ?';
        $params[] = $categoryFilter;
    }

    if ($search) {
        $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR p.material LIKE ?)';
        $like = '%' . $search . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($minPrice !== '') {
        $sql .= ' AND p.price >= ?';
        $params[] = $minPrice;
    }

    if ($maxPrice !== '') {
        $sql .= ' AND p.price <= ?';
        $params[] = $maxPrice;
    }

    if ($inStock) {
        $sql .= ' AND p.stock > 0';
    }

    $orderBy = match ($sort) {
        'price_asc' => 'p.price ASC, p.name ASC',
        'price_desc' => 'p.price DESC, p.name ASC',
        'stock' => 'p.stock DESC, p.name ASC',
        'featured' => 'p.is_featured DESC, p.name ASC',
        default => 'p.name ASC',
    };

    $sql .= ' ORDER BY ' . $orderBy;

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    $categories = $db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
    $priceBounds = $db->query('SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM products')->fetch();
} catch (PDOException $e) {
    $products = [];
    $categories = [];
    $priceBounds = ['min_price' => 0, 'max_price' => 0];
}

function shortProductText(string $text, int $limit = 96): string
{
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $limit, '...', 'UTF-8');
    }

    return strlen($text) > $limit ? substr($text, 0, $limit - 3) . '...' : $text;
}

$activeFilters = (int)($search !== '') + (int)($categoryFilter !== '') + (int)($minPrice !== '') + (int)($maxPrice !== '') + (int)$inStock;

require_once 'includes/header.php';
?>

<section class="page-hero page-hero-sm">
    <div class="container">
        <span class="section-label">Каталог</span>
        <h1 class="page-title">Все чехлы</h1>
        <p class="page-desc">Найдите идеальную защиту для вашего инструмента</p>
    </div>
</section>

<section class="section catalog-section">
    <div class="container">
        <div class="catalog-layout">
            <aside class="catalog-sidebar">
                <form class="filter-panel" method="get">
                    <?php if ($categoryFilter): ?>
                        <input type="hidden" name="category" value="<?= e($categoryFilter) ?>">
                    <?php endif; ?>

                    <div class="filter-group">
                        <label for="search">Поиск</label>
                        <div class="search-form search-form-inline">
                            <input type="search" id="search" name="search" placeholder="Название, материал..." value="<?= e($search) ?>">
                            <button type="submit" aria-label="Найти">🔍</button>
                        </div>
                    </div>

                    <div class="filter-group">
                        <label>Цена, ₽</label>
                        <div class="price-inputs">
                            <input type="number" name="min_price" placeholder="от <?= (int)($priceBounds['min_price'] ?? 0) ?>" value="<?= e((string)$minPrice) ?>" min="0">
                            <input type="number" name="max_price" placeholder="до <?= (int)($priceBounds['max_price'] ?? 0) ?>" value="<?= e((string)$maxPrice) ?>" min="0">
                        </div>
                    </div>

                    <label class="check-row">
                        <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?>>
                        <span>Только в наличии</span>
                    </label>

                    <div class="filter-group">
                        <label for="sort">Сортировка</label>
                        <select id="sort" name="sort" data-auto-submit>
                            <?php foreach ($sortOptions as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary btn-block">Применить</button>
                        <?php if ($activeFilters > 0): ?>
                            <a href="catalog.php" class="btn btn-outline btn-block">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>

                <h3>Категории</h3>
                <ul class="filter-list">
                    <li>
                        <a href="<?= e(catalogUrl(['category' => null])) ?>" class="<?= !$categoryFilter ? 'active' : '' ?>">Все товары</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="<?= e(catalogUrl(['category' => $cat['slug']])) ?>"
                           class="<?= $categoryFilter === $cat['slug'] ? 'active' : '' ?>">
                            <?= e($cat['name']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <div class="catalog-main">
                <div class="catalog-toolbar">
                    <div>
                        <p class="catalog-count">Найдено: <?= count($products) ?> <?= getRussianPlural(count($products), ['товар', 'товара', 'товаров']) ?></p>
                        <?php if ($activeFilters > 0): ?>
                            <p class="catalog-filter-note">Активных фильтров: <?= $activeFilters ?></p>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-secondary compare-open" data-compare-open disabled>Сравнить выбранные</button>
                </div>

                <?php if (empty($products)): ?>
                    <div class="empty-state">
                        <span class="empty-icon">🔍</span>
                        <h3>Товары не найдены</h3>
                        <p>Попробуйте изменить фильтры или поисковый запрос</p>
                        <a href="catalog.php" class="btn btn-primary">Сбросить фильтры</a>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                        <?php $shortDesc = shortProductText($product['description'] ?? ''); ?>
                        <article class="product-card"
                                 data-product-id="<?= (int)$product['id'] ?>"
                                 data-name="<?= e($product['name']) ?>"
                                 data-price="<?= (float)$product['price'] ?>"
                                 data-material="<?= e($product['material']) ?>"
                                 data-stock="<?= (int)$product['stock'] ?>"
                                 data-category="<?= e($product['category_name']) ?>">
                            <a href="product.php?slug=<?= e($product['slug']) ?>" class="product-image">
                                <img src="<?= e(getProductImage($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                                <span class="product-badge"><?= e($product['category_name']) ?></span>
                            </a>
                            <div class="product-info">
                                <div class="product-meta-row">
                                    <span class="product-material"><?= e($product['material']) ?></span>
                                    <button type="button" class="favorite-btn" data-favorite="<?= (int)$product['id'] ?>" title="В избранное" aria-label="В избранное">♡</button>
                                </div>
                                <h3><a href="product.php?slug=<?= e($product['slug']) ?>"><?= e($product['name']) ?></a></h3>
                                <p class="product-desc"><?= e($shortDesc) ?></p>
                                <div class="product-card-specs">
                                    <span><?= $product['stock'] > 0 ? 'В наличии: ' . (int)$product['stock'] . ' шт.' : 'Нет в наличии' ?></span>
                                    <?php if ((int)$product['is_featured'] === 1): ?>
                                        <span>Хит</span>
                                    <?php endif; ?>
                                </div>
                                <label class="compare-check">
                                    <input type="checkbox" data-compare>
                                    <span>Сравнить</span>
                                </label>
                                <div class="product-footer">
                                    <span class="product-price"><?= formatPrice((float)$product['price']) ?></span>
                                    <div class="product-actions">
                                        <a href="product.php?slug=<?= e($product['slug']) ?>" class="btn-more">Подробнее</a>
                                        <form action="cart.php" method="post" class="add-form">
                                            <input type="hidden" name="action" value="add">
                                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                            <button type="submit" class="btn-add" title="В корзину">+</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="compare-modal" data-compare-modal aria-hidden="true">
    <div class="compare-modal-panel">
        <button type="button" class="compare-close" data-compare-close aria-label="Закрыть">×</button>
        <h2>Сравнение товаров</h2>
        <div class="compare-content" data-compare-content></div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
