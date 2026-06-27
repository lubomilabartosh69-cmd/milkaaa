<?php

function getMailConfig(): array
{
    static $config = null;
    if ($config === null) {
        $file = __DIR__ . '/../mail.config.php';
        if (file_exists($file)) {
            $config = require $file;
        } else {
            $config = require __DIR__ . '/../mail.config.example.php';
        }
    }
    return $config;
}

function sendSmtpMail(string $to, string $subject, string $body, ?string $replyTo = null): bool
{
    $cfg = getMailConfig();

    if (empty($cfg['shop_email']) || str_contains($cfg['shop_email'], 'your-email')) {
        return false;
    }

    if ($cfg['smtp_pass'] === 'your-app-password' || $cfg['smtp_pass'] === '') {
        return false;
    }

    $host = $cfg['smtp_host'];
    $port = (int)$cfg['smtp_port'];
    $secure = $cfg['smtp_secure'] ?? 'tls';
    $user = $cfg['smtp_user'];
    $pass = $cfg['smtp_pass'];
    $from = $cfg['from_email'];
    $fromName = $cfg['from_name'] ?? 'CaseTone';

    $prefix = ($secure === 'ssl') ? 'ssl://' : '';
    $socket = @fsockopen($prefix . $host, $port, $errno, $errstr, 15);
    if (!$socket) {
        return false;
    }

    stream_set_timeout($socket, 15);

    $read = function () use ($socket): string {
        $data = '';
        while ($line = fgets($socket, 515)) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') break;
        }
        return $data;
    };

    $send = function (string $cmd) use ($socket, $read): string {
        fwrite($socket, $cmd . "\r\n");
        return $read();
    };

    $read();
    $send('EHLO localhost');

    if ($secure === 'tls') {
        $send('STARTTLS');
        stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        $send('EHLO localhost');
    }

    $send('AUTH LOGIN');
    $send(base64_encode($user));
    $resp = $send(base64_encode($pass));
    if (!str_starts_with($resp, '235')) {
        fclose($socket);
        return false;
    }

    $send('MAIL FROM:<' . $from . '>');
    $send('RCPT TO:<' . $to . '>');
    $send('DATA');

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';

    $headers = "From: {$encodedFromName} <{$from}>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: base64\r\n";
    if ($replyTo) {
        $headers .= "Reply-To: {$replyTo}\r\n";
    }

    $message = $headers . "\r\n" . chunk_split(base64_encode($body));
    fwrite($socket, $message . "\r\n.\r\n");
    $result = $read();
    $send('QUIT');
    fclose($socket);

    return str_starts_with($result, '250');
}

function buildOrderEmailHtml(int $orderId, array $customer, array $items, float $total): string
{
    $rows = '';
    foreach ($items as $item) {
        $sum = $item['price'] * $item['quantity'];
        $rows .= '<tr>
            <td style="padding:8px;border-bottom:1px solid #eee;">' . htmlspecialchars($item['name']) . '</td>
            <td style="padding:8px;border-bottom:1px solid #eee;text-align:center;">' . (int)$item['quantity'] . '</td>
            <td style="padding:8px;border-bottom:1px solid #eee;text-align:right;">' . number_format($sum, 0, '.', ' ') . ' ₽</td>
        </tr>';
    }

    return '<!DOCTYPE html><html><body style="font-family:Arial,sans-serif;color:#333;max-width:600px;margin:0 auto;">
        <div style="background:#0a0a0b;color:#c9a227;padding:24px;text-align:center;">
            <h1 style="margin:0;color:#c9a227;">CaseTone</h1>
            <p style="color:#f5f3ef;margin:8px 0 0;">Новый заказ #' . $orderId . '</p>
        </div>
        <div style="padding:24px;">
            <h2 style="color:#333;">Данные клиента</h2>
            <p><strong>Имя:</strong> ' . htmlspecialchars($customer['name']) . '</p>
            <p><strong>Email:</strong> ' . htmlspecialchars($customer['email']) . '</p>
            <p><strong>Телефон:</strong> ' . htmlspecialchars($customer['phone']) . '</p>
            <p><strong>Адрес:</strong> ' . nl2br(htmlspecialchars($customer['address'])) . '</p>
            <h2 style="color:#333;margin-top:24px;">Товары</h2>
            <table style="width:100%;border-collapse:collapse;">
                <tr style="background:#f5f5f5;">
                    <th style="padding:8px;text-align:left;">Товар</th>
                    <th style="padding:8px;">Кол-во</th>
                    <th style="padding:8px;text-align:right;">Сумма</th>
                </tr>
                ' . $rows . '
            </table>
            <p style="font-size:20px;font-weight:bold;text-align:right;margin-top:16px;color:#c9a227;">
                Итого: ' . number_format($total, 0, '.', ' ') . ' ₽
            </p>
        </div>
    </body></html>';
}

function sendOrderNotification(int $orderId, array $customer, array $items, float $total): array
{
    $cfg = getMailConfig();
    $shopEmail = $cfg['shop_email'] ?? '';
    $sent = ['shop' => false, 'customer' => false];

    if (empty($shopEmail) || str_contains($shopEmail, 'your-email')) {
        return $sent;
    }

    $html = buildOrderEmailHtml($orderId, $customer, $items, $total);

    $sent['shop'] = sendSmtpMail(
        $shopEmail,
        "🎸 Новый заказ #{$orderId} — CaseTone",
        $html,
        $customer['email']
    );

    $customerHtml = '<!DOCTYPE html><html><body style="font-family:Arial,sans-serif;color:#333;max-width:600px;margin:0 auto;">
        <div style="background:#0a0a0b;color:#c9a227;padding:24px;text-align:center;">
            <h1 style="margin:0;">Спасибо за заказ!</h1>
        </div>
        <div style="padding:24px;">
            <p>Здравствуйте, ' . htmlspecialchars($customer['name']) . '!</p>
            <p>Ваш заказ <strong>#' . $orderId . '</strong> принят. Мы свяжемся с вами в ближайшее время.</p>
            <p style="font-size:18px;font-weight:bold;color:#c9a227;">Сумма: ' . number_format($total, 0, '.', ' ') . ' ₽</p>
            <p>С уважением,<br>Команда CaseTone</p>
        </div>
    </body></html>';

    $sent['customer'] = sendSmtpMail(
        $customer['email'],
        "Заказ #{$orderId} принят — CaseTone",
        $customerHtml
    );

    return $sent;
}

function isMailConfigured(): bool
{
    $cfg = getMailConfig();
    return !empty($cfg['shop_email'])
        && !str_contains($cfg['shop_email'], 'your-email')
        && !empty($cfg['smtp_pass'])
        && $cfg['smtp_pass'] !== 'your-app-password';
}
