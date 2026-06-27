<?php
/**
 * Настройки почты — скопируйте в mail.config.php и укажите свои данные.
 * Для Gmail: включите 2FA и создайте «Пароль приложения»:
 * https://myaccount.google.com/apppasswords
 */
return [
    // Email магазина — сюда приходят заказы (ваша мобильная почта)
    'shop_email' => 'your-email@gmail.com',

    // SMTP (Gmail, Yandex, Mail.ru)
    'smtp_host'   => 'smtp.gmail.com',
    'smtp_port'   => 587,
    'smtp_user'   => 'your-email@gmail.com',
    'smtp_pass'   => 'your-app-password',
    'smtp_secure' => 'tls', // tls или ssl

    // От кого отправляются письма
    'from_email'  => 'your-email@gmail.com',
    'from_name'   => 'CaseTone',
];
