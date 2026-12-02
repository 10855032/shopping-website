<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond_with_error(int $status, string $message): never
{
    http_response_code($status);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'POST', 'DELETE'], true)) {
    header('Allow: GET, POST, DELETE');
    respond_with_error(405, '不支援的請求方式。');
}

if ($method === 'POST') {
    try {
        $payload = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        respond_with_error(400, '購物車資料格式錯誤。');
    }

    if (!is_array($payload)) {
        respond_with_error(400, '購物車資料格式錯誤。');
    }

    $productId = filter_var(
        $payload['product_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    $quantity = filter_var(
        $payload['quantity'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 4294967295]]
    );

    if ($productId === false || $quantity === false) {
        respond_with_error(400, '請選擇有效商品及數量。');
    }
}

try {
    $database = database_connection();

    if ($method === 'GET') {
        $items = $database->query(
            'SELECT p.product_id, p.name, p.category, p.price, c.quantity, '
            . '(p.price * c.quantity) AS subtotal '
            . 'FROM cart AS c '
            . 'INNER JOIN product AS p ON p.product_id = c.product_id '
            . 'ORDER BY p.product_id'
        )->fetchAll();

        $summary = $database->query(
            'SELECT COALESCE(SUM(c.quantity), 0) AS count, '
            . 'COALESCE(SUM(p.price * c.quantity), 0) AS total '
            . 'FROM cart AS c '
            . 'INNER JOIN product AS p ON p.product_id = c.product_id'
        )->fetch();

        echo json_encode(
            ['items' => $items, 'count' => (int) $summary['count'], 'total' => $summary['total']],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
        exit;
    }

    if ($method === 'DELETE') {
        $database->exec('DELETE FROM cart');
        echo json_encode(
            ['items' => [], 'count' => 0, 'total' => 0],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
        exit;
    }

    $productStatement = $database->prepare('SELECT product_id FROM product WHERE product_id = :id');
    $productStatement->execute(['id' => $productId]);
    if ($productStatement->fetch() === false) {
        respond_with_error(404, '找不到這項商品。');
    }

    $statement = $database->prepare(
        'INSERT INTO cart (product_id, quantity) VALUES (:product_id, :quantity) '
        . 'ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)'
    );
    $statement->execute(['product_id' => $productId, 'quantity' => $quantity]);

    $quantityStatement = $database->prepare('SELECT quantity FROM cart WHERE product_id = :id');
    $quantityStatement->execute(['id' => $productId]);
    $cartItem = $quantityStatement->fetch();
    if ($cartItem === false) {
        throw new RuntimeException('The cart item could not be read after it was updated.');
    }

    $summary = $database->query(
        'SELECT COALESCE(SUM(c.quantity), 0) AS count, '
        . 'COALESCE(SUM(p.price * c.quantity), 0) AS total '
        . 'FROM cart AS c '
        . 'INNER JOIN product AS p ON p.product_id = c.product_id'
    )->fetch();

    echo json_encode(
        [
            'quantity' => (int) $cartItem['quantity'],
            'count' => (int) $summary['count'],
            'total' => $summary['total'],
        ],
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );
} catch (PDOException | RuntimeException $error) {
    error_log($error->getMessage());
    respond_with_error(500, '無法更新購物車，請檢查伺服器的資料庫設定。');
}
