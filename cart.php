<?php
require_once 'includes/config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add' && isset($_POST['product_id'])) {
    $productId = (int)$_POST['product_id'];
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    try {
        $db = getDB();
        $stmt = $db->prepare('SELECT id, name, price, stock FROM products WHERE id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product && $product['stock'] >= $quantity) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => (float)$product['price'],
                    'quantity' => $quantity,
                ];
            }

            $slug = $_POST['slug'] ?? '';
            if ($slug) {
                header('Location: product.php?slug=' . urlencode($slug) . '&added=1');
            } else {
                header('Location: cart.php?added=1');
            }
            exit;
        }
    } catch (PDOException $e) {
        // fall through
    }
}

if ($action === 'update' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $id = (int)$id;
        $qty = max(0, (int)$qty);
        if ($qty === 0) {
            unset($_SESSION['cart'][$id]);
        } elseif (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    header('Location: cart.php');
    exit;
}

if ($action === 'remove' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

$pageTitle = 'Корзина';
$cart = $_SESSION['cart'] ?? [];
$total = getCartTotal();
$added = isset($_GET['added']);

require_once 'includes/header.php';
?>

<section class="page-hero page-hero-sm">
    <div class="container">
        <h1 class="page-title">Корзина</h1>
    </div>
</section>

<section class="section cart-section">
    <div class="container">
        <?php if ($added): ?>
        <div class="toast toast-success">✓ Товар добавлен в корзину!</div>
        <?php endif; ?>

        <?php if (empty($cart)): ?>
        <div class="empty-state">
            <span class="empty-icon">🛒</span>
            <h3>Корзина пуста</h3>
            <p>Добавьте чехлы из каталога, чтобы оформить заказ</p>
            <a href="catalog.php" class="btn btn-primary">Перейти в каталог</a>
        </div>
        <?php else: ?>
        <form method="post" action="cart.php">
            <input type="hidden" name="action" value="update">
            <div class="cart-table-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Кол-во</th>
                            <th>Сумма</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $item): ?>
                        <tr>
                            <td class="cart-product-name"><?= e($item['name']) ?></td>
                            <td><?= formatPrice($item['price']) ?></td>
                            <td>
                                <input type="number" name="quantities[<?= (int)$item['id'] ?>]"
                                       value="<?= (int)$item['quantity'] ?>" min="1" max="99" class="qty-input">
                            </td>
                            <td class="cart-subtotal"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                            <td>
                                <a href="cart.php?action=remove&id=<?= (int)$item['id'] ?>" class="cart-remove" title="Удалить">✕</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="cart-actions">
                <button type="submit" class="btn btn-outline">Обновить корзину</button>
                <a href="cart.php?action=clear" class="btn btn-text">Очистить</a>
            </div>
        </form>

        <div class="cart-summary">
            <div class="summary-card">
                <h3>Итого</h3>
                <div class="summary-row">
                    <span>Товаров:</span>
                    <span><?= getCartCount() ?> шт.</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Сумма:</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary btn-lg btn-block">Оформить заказ</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
