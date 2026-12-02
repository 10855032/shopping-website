<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $statement = database_connection()->query(
        'SELECT product_id, name, category, price, description FROM product ORDER BY product_id'
    );

    echo json_encode(
        ['products' => $statement->fetchAll()],
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );
} catch (PDOException | RuntimeException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Could not load products. Check the server database configuration.']);
}
