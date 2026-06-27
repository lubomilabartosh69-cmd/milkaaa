<?php
$pageTitle = 'Контакты';
require_once 'includes/config.php';
require_once 'includes/mailer.php';

$sent = false;
$errors = [];
$emailSent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Укажите имя';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный email';
    if ($message === '') $errors[] = 'Напишите сообщение';

    if (empty($errors)) {
        $sent = true;
        
        // Send email notification
        if (isMailConfigured()) {
            $html = '<!DOCTYPE html><html><body style="font-family:Arial,sans-serif;color:#333;max-width:600px;margin:0 auto;">
                <div style="background:#0a0a0b;color:#c9a227;padding:24px;text-align:center;">
                    <h1 style="margin:0;color:#c9a227;">CaseTone</h1>
                    <p style="color:#f5f3ef;margin:8px 0 0;">Новое сообщение с сайта</p>
                </div>
                <div style="padding:24px;">
                    <h2 style="color:#333;">Данные отправителя</h2>
                    <p><strong>Имя:</strong> ' . htmlspecialchars($name) . '</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
                    <h2 style="color:#333;margin-top:24px;">Сообщение</h2>
                    <p style="background:#f5f5f5;padding:16px;border-radius:8px;">' . nl2br(htmlspecialchars($message)) . '</p>
                </div>
            </body></html>';
            
            $cfg = getMailConfig();
            $emailSent = sendSmtpMail(
                $cfg['shop_email'],
                "Новое сообщение от " . htmlspecialchars($name) . " — CaseTone",
                $html,
                $email
            );
        }
    }
}

require_once 'includes/header.php';
?>

<section class="page-hero page-hero-sm">
    <div class="container">
        <span class="section-label">Связаться с нами</span>
        <h1 class="page-title">Контакты</h1>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-layout">
            <div class="contact-info">
                <h2>Мы на связи</h2>
                <div class="contact-item">
                    <span class="contact-icon">📞</span>
                    <div>
                        <strong>Телефон</strong>
                        <p>+7 (495) 123-45-67</p>
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">✉</span>
                    <div>
                        <strong>Email</strong>
                        <p>info@casetone.ru</p>
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📍</span>
                    <div>
                        <strong>Адрес</strong>
                        <p>Москва, ул. Музыкальная, 12<br>Пн–Пт: 10:00–19:00</p>
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">💬</span>
                    <div>
                        <strong>Telegram</strong>
                        <p>@casetone_shop</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrap">
                <?php if ($sent): ?>
                <div class="success-card success-card-sm">
                    <div class="success-icon">✓</div>
                    <h3>Сообщение отправлено!</h3>
                    <p>Мы ответим вам в течение 24 часов.</p>
                    <?php if ($emailSent): ?>
                        <p class="email-notice success">📧 Уведомление отправлено на почту магазина</p>
                    <?php elseif (!isMailConfigured()): ?>
                        <p class="email-notice warn">⚠ Настройте mail.config.php для получения сообщений на email</p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <h2>Напишите нам</h2>
                <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $err): ?>
                        <p><?= e($err) ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="post" class="contact-form">
                    <div class="form-group">
                        <label for="name">Имя</label>
                        <input type="text" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="message">Сообщение</label>
                        <textarea id="message" name="message" rows="5" required><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
