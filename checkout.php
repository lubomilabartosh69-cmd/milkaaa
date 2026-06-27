<?php
require_once 'includes/config.php';
require_once 'includes/mailer.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$pageTitle = 'Оформление заказа';
$errors = [];
$success = false;
$emailStatus = ['shop' => false, 'customer' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '') $errors[] = 'Укажите имя';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный email';
    if ($phone === '') $errors[] = 'Укажите телефон';
    if ($address === '') $errors[] = 'Укажите адрес доставки';

    if (empty($errors)) {
        try {
            $db = getDB();
            $db->beginTransaction();

            $total = getCartTotal();
            $stmt = $db->prepare('INSERT INTO orders (customer_name, email, phone, address, total) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, $address, $total]);
            $orderId = (int)$db->lastInsertId();

            $itemStmt = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)');
            foreach ($cart as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['name'], $item['quantity'], $item['price']]);
            }

            $db->commit();

            $orderItems = array_values($cart);
            $mailSent = sendOrderNotification($orderId, [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
            ], $orderItems, $total);

            $_SESSION['cart'] = [];
            $success = true;
            $orderNumber = $orderId;
            $emailStatus = $mailSent;
        } catch (PDOException $e) {
            $db->rollBack();
            $errors[] = 'Ошибка при оформлении заказа. Попробуйте позже.';
        }
    }
}

$total = getCartTotal();

require_once 'includes/header.php';
?>

<section class="page-hero page-hero-sm">
    <div class="container">
        <h1 class="page-title">Оформление заказа</h1>
    </div>
</section>

<section class="section checkout-section">
    <div class="container">
        <?php if ($success): ?>
        <div class="success-card">
            <div class="success-icon">✓</div>
            <h2>Заказ оформлен!</h2>
            <p>Номер вашего заказа: <strong>#<?= (int)$orderNumber ?></strong></p>
            <p>Мы свяжемся с вами в ближайшее время для подтверждения.</p>
            <?php if (!empty($emailStatus['shop'])): ?>
                <p class="email-notice success">📧 Уведомление отправлено на почту магазина</p>
            <?php elseif (!isMailConfigured()): ?>
                <p class="email-notice warn">⚠ Настройте mail.config.php для получения заказов на email</p>
            <?php endif; ?>
            <?php if (!empty($emailStatus['customer'])): ?>
                <p class="email-notice success">📧 Подтверждение отправлено на ваш email</p>
            <?php endif; ?>
            <a href="catalog.php" class="btn btn-primary">Продолжить покупки</a>
        </div>
        <?php else: ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="checkout-layout">
            <form method="post" class="checkout-form">
                <h2>Данные для доставки</h2>
                <div class="form-group">
                    <label for="name">Имя *</label>
                    <input type="text" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Телефон *</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+7 (___) ___-__-__" value="<?= e($_POST['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="address">Адрес доставки *</label>
                    <textarea id="address" name="address" rows="3" required><?= e($_POST['address'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Подтвердить заказ</button>
            </form>

            <div class="checkout-summary">
                <h2>Ваш заказ</h2>
                <ul class="checkout-items">
                    <?php foreach ($cart as $item): ?>
                    <li>
                        <span><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></span>
                        <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="checkout-total">
                    <span>Итого:</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
