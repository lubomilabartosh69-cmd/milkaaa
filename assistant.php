<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? '');

if ($message === '') {
    echo json_encode(['reply' => 'Напишите ваш вопрос — я помогу подобрать чехол!']);
    exit;
}

$msg = mb_strtolower($message, 'UTF-8');
$reply = '';

try {
    $db = getDB();
    $products = $db->query('
        SELECT p.name, p.slug, p.price, p.material, p.description, c.name AS category, c.slug AS cat_slug
        FROM products p JOIN categories c ON p.category_id = c.id
        ORDER BY p.price
    ')->fetchAll();
    $categories = $db->query('SELECT name, slug, description FROM categories')->fetchAll();
} catch (PDOException $e) {
    echo json_encode(['reply' => 'Сейчас не могу подключиться к каталогу. Попробуйте позже или позвоните нам.']);
    exit;
}

function findProducts(array $products, callable $filter, int $limit = 3): array
{
    return array_slice(array_values(array_filter($products, $filter)), 0, $limit);
}

function formatProductList(array $items): string
{
    if (empty($items)) return '';
    $lines = [];
    foreach ($items as $p) {
        $lines[] = "• **{$p['name']}** — " . number_format((float)$p['price'], 0, '.', ' ') . " ₽ ({$p['material']})";
    }
    return implode("\n", $lines);
}

// Приветствие
if (preg_match('/привет|здравств|добр|hello|hi\b/u', $msg)) {
    $reply = "Привет! 👋 Я AI-помощник CaseTone. Помогу выбрать чехол для гитары.\n\n"
        . "Спросите, например:\n"
        . "• «Чехол для электрогитары»\n"
        . "• «Недорогой чехол до 4000 рублей»\n"
        . "• «Жёсткий чехол для тура»\n"
        . "• «Доставка и гарантия»";
}

// Доставка
elseif (preg_match('/доставк|курьер|отправ|получ/u', $msg)) {
    $reply = "🚚 **Доставка:**\n"
        . "• Москва — в день заказа (курьер)\n"
        . "• Россия — 2–5 рабочих дней (СДЭК, Почта)\n"
        . "• Бесплатно при заказе от 10 000 ₽\n\n"
        . "Оформите заказ на сайте — мы перезвоним для подтверждения.";
}

// Гарантия
elseif (preg_match('/гарант|возврат|обмен|ремонт/u', $msg)) {
    $reply = "🛡️ **Гарантия 2 года** на все чехлы.\n\n"
        . "• Бесплатный обмен в течение 14 дней\n"
        . "• Возврат, если товар не подошёл\n"
        . "• Ремонт фурнитуры по гарантии\n\n"
        . "Подробнее: страница «О нас» или напишите на info@casetone.ru";
}

// Цена / бюджет
elseif (preg_match('/дешев|недорог|бюджет|до\s*(\d+)/u', $msg, $m)) {
    $maxPrice = isset($m[1]) ? (int)$m[1] : 4000;
    $found = findProducts($products, fn($p) => (float)$p['price'] <= $maxPrice);
    if ($found) {
        $reply = "💰 Чехлы до " . number_format($maxPrice, 0, '.', ' ') . " ₽:\n\n"
            . formatProductList($found)
            . "\n\nОткройте каталог для подробностей!";
    } else {
        $reply = "К сожалению, чехлов до {$maxPrice} ₽ не нашлось. Самый доступный — Nylon Classic Light за 1 990 ₽.";
    }
}

// Дорогой / премиум
elseif (preg_match('/премиум|дорог|лучш|топ|flight|prof/u', $msg)) {
    $found = findProducts($products, fn($p) => (float)$p['price'] >= 8000);
    usort($found, fn($a, $b) => (float)$b['price'] <=> (float)$a['price']);
    $found = array_slice($found, 0, 3);
    $reply = "⭐ **Премиум-линейка:**\n\n" . formatProductList($found)
        . "\n\nFlight Case Strat — выбор профессионалов для туров!";
}

// Мягкий / gig bag
elseif (preg_match('/мягк|gig\s*bag|рюкзак|лёгк|легк/u', $msg)) {
    $found = findProducts($products, fn($p) =>
        str_contains(mb_strtolower($p['material']), 'нейлон')
        || str_contains(mb_strtolower($p['material']), 'nylon')
        || str_contains(mb_strtolower($p['material']), 'oxford')
        || str_contains(mb_strtolower($p['name']), 'soft')
        || str_contains(mb_strtolower($p['name']), 'gig')
        || str_contains(mb_strtolower($p['name']), 'nylon')
    );
    $reply = "🎒 **Мягкие чехлы (gig bag):**\n\n" . formatProductList($found)
        . "\n\nЛёгкие, с рюкзачными лямками — идеально для репетиций.";
}

// Жёсткий
elseif (preg_match('/жёстк|жестк|hard|flight|защит/u', $msg)) {
    $found = findProducts($products, fn($p) =>
        str_contains(mb_strtolower($p['material']), 'abs')
        || str_contains(mb_strtolower($p['material']), 'фанер')
        || str_contains(mb_strtolower($p['material']), 'поликарбонат')
        || str_contains(mb_strtolower($p['name']), 'hard')
        || str_contains(mb_strtolower($p['name']), 'flight')
        || str_contains(mb_strtolower($p['name']), 'guardian')
        || str_contains(mb_strtolower($p['name']), 'armor')
    );
    $reply = "🛡️ **Жёсткие чехлы:**\n\n" . formatProductList($found)
        . "\n\nМаксимальная защита для перевозки и перелётов.";
}

// Категории
elseif (preg_match('/электр|strat|les\s*paul|tele/u', $msg)) {
    $found = findProducts($products, fn($p) => $p['cat_slug'] === 'electric', 5);
    $reply = "⚡ **Чехлы для электрогитары:**\n\n" . formatProductList($found);
}
elseif (preg_match('/акуст|дредноут|folk|акустич/u', $msg)) {
    $found = findProducts($products, fn($p) => $p['cat_slug'] === 'acoustic', 5);
    $reply = "🎸 **Чехлы для акустики:**\n\n" . formatProductList($found);
}
elseif (preg_match('/бас|bass/u', $msg)) {
    $found = findProducts($products, fn($p) => $p['cat_slug'] === 'bass', 5);
    $reply = "🎵 **Чехлы для бас-гитары:**\n\n" . formatProductList($found);
}
elseif (preg_match('/классич|classic|испан/u', $msg)) {
    $found = findProducts($products, fn($p) => $p['cat_slug'] === 'classical', 5);
    $reply = "🎻 **Чехлы для классической гитары:**\n\n" . formatProductList($found);
}

// Помощь с выбором
elseif (preg_match('/помог|выбер|подбер|посовет|какой|что лучше|не знаю/u', $msg)) {
    $reply = "Расскажите подробнее:\n\n"
        . "1️⃣ Какая у вас гитара? (электро / акустика / бас / классика)\n"
        . "2️⃣ Для чего нужен чехол? (дом / репетиции / туры / перелёты)\n"
        . "3️⃣ Бюджет?\n\n"
        . "Или посмотрите каталог — там 10 моделей с описаниями!";
}

// Контакты
elseif (preg_match('/контакт|телефон|позвон|email|почт|адрес/u', $msg)) {
    $reply = "📞 **Контакты CaseTone:**\n\n"
        . "• Телефон: +7 (495) 123-45-67\n"
        . "• Email: info@casetone.ru\n"
        . "• Адрес: Москва, ул. Музыкальная, 12\n"
        . "• Telegram: @casetone_shop\n"
        . "• Пн–Пт: 10:00–19:00";
}

// Заказ
elseif (preg_match('/заказ|купить|оформ|корзин/u', $msg)) {
    $reply = "🛒 **Как заказать:**\n\n"
        . "1. Выберите чехол в каталоге\n"
        . "2. Нажмите «+» — товар попадёт в корзину\n"
        . "3. Оформите заказ с адресом доставки\n"
        . "4. Мы перезвоним для подтверждения\n\n"
        . "Заказ также придёт на email магазина автоматически!";
}

// Поиск по названию
else {
    $found = [];
    foreach ($products as $p) {
        $searchIn = mb_strtolower($p['name'] . ' ' . $p['material'] . ' ' . $p['category'] . ' ' . $p['description'], 'UTF-8');
        $words = preg_split('/\s+/u', $msg, -1, PREG_SPLIT_NO_EMPTY);
        $match = false;
        foreach ($words as $word) {
            if (mb_strlen($word) >= 3 && str_contains($searchIn, $word)) {
                $match = true;
                break;
            }
        }
        if ($match) $found[] = $p;
    }

    if ($found) {
        $reply = "Нашёл подходящие модели:\n\n" . formatProductList(array_slice($found, 0, 4));
    } else {
        $catList = implode(', ', array_column($categories, 'name'));
        $reply = "Не совсем понял вопрос 🤔\n\n"
            . "Я могу помочь с:\n"
            . "• Выбором чехла ({$catList})\n"
            . "• Подбором по бюджету\n"
            . "• Доставкой и гарантией\n"
            . "• Оформлением заказа\n\n"
            . "Попробуйте переформулировать!";
    }
}

// Convert markdown-style ** to nothing for plain display (JS will handle basic formatting)
$reply = str_replace('**', '', $reply);

$suggestions = ['Чехол для электрогитары', 'Доставка', 'Недорогой чехол', 'Жёсткий case для тура'];

echo json_encode(['reply' => $reply, 'suggestions' => $suggestions], JSON_UNESCAPED_UNICODE);
