<?php
ini_set('display_errors', '0');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function price($value)
{
    return number_format($value, 0, ',', ' ') . ' ₽';
}

function query($sql, ...$args)
{
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}

function reply($message = '', $ok = false)
{
    header('Content-Type: application/json');
    echo json_encode(compact('message', 'ok'));
    exit();
}

$c = require __DIR__ . '/config.php';
try {
    $db = new PDO(
        "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4",
        $c['user'],
        $c['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ],
    );
    $products = query('SELECT * FROM products ORDER BY position_no')->fetchAll();
} catch (PDOException $e) {
    http_response_code(503);
    exit(
        '<meta charset="utf-8"><h2>База магазина недоступна</h2>Запустите MySQL, импортируйте shop.sql и проверьте config.php и расширение pdo_mysql.'
    );
}
$uid = $_SESSION['id'] ?? null;
$token = $_SESSION['token'] ??= bin2hex(random_bytes(32));

// Обработка запросов из форм и корзины
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($token, (string) ($_POST['token'] ?? ''))) {
        reply('Обновите страницу и повторите попытку.');
    }
    $action = $_POST['action'] ?? '';
    if (in_array($action, ['login', 'register'], true)) {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            reply('Проверьте адрес почты.');
        }
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            reply('Пароль должен содержать от 8 символов до 72 байт.');
        }
        if ($action === 'register') {
            try {
                query(
                    'INSERT INTO users(email,password_hash) VALUES(?,?)',
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                );
                $uid = $db->lastInsertId();
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    reply('Эта почта уже зарегистрирована.');
                }
                throw $e;
            }
        } else {
            $user = query('SELECT * FROM users WHERE email=?', $email)->fetch();
            if (!$user || !password_verify($password, $user['password_hash'])) {
                reply('Неверная почта или пароль.');
            }
            $uid = $user['id'];
        }
        session_regenerate_id(true);
        $_SESSION = ['id' => $uid, 'email' => $email];
        reply('', true);
    }
    if (!$uid) {
        reply('Войдите в аккаунт.');
    }
    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        reply('', true);
    }
    if ($action === 'feedback') {
        $message = trim($_POST['message'] ?? '');
        if (mb_strlen($message) < 5 || mb_strlen($message) > 2000) {
            reply('Напишите от 5 до 2000 символов.');
        }
        query('INSERT INTO feedback(user_id,message) VALUES(?,?)', $uid, $message);
        reply('Ваше сообщение сохранено. Спасибо!', true);
    }
    $id = (int) ($_POST['product'] ?? 0);
    if (!in_array($id, array_column($products, 'id'))) {
        reply('Товар не найден.');
    }
    if ($action === 'add') {
        query('INSERT IGNORE INTO shopping_list VALUES(?,?)', $uid, $id);
    } elseif ($action === 'remove') {
        query('DELETE FROM shopping_list WHERE user_id=? AND product_id=?', $uid, $id);
    } else {
        reply('Неизвестное действие.');
    }
    reply('', true);
}

// Данные для отображения страниц
$saved = $uid
    ? query('SELECT product_id FROM shopping_list WHERE user_id=?', $uid)->fetchAll(
        PDO::FETCH_COLUMN,
    )
    : [];
$categories = [];
foreach ($products as $p) {
    $categories[$p['category']] ??= $p['id'];
}
$page = $_GET['page'] ?? 'home';
if ($page === 'list' && !$uid) {
    $page = 'home';
}
$item = array_column($products, null, 'id')[(int) ($_GET['id'] ?? 0)] ?? null;
$titles = [
    'home' => 'Главная',
    'shop' => 'Магазин',
    'contacts' => 'Контакты',
    'list' => 'Корзина',
    'product' => $item['name'] ?? null,
];
if (!isset($titles[$page])) {
    http_response_code(404);
    $page = 'error';
    $titles[$page] = 'Страница не найдена';
}

$featured = array_filter($products, fn($p) => in_array($p['id'], [7508, 7555, 3127, 7791]));
