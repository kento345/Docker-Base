
<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

session_start();

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user']['id'])) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'ログインしてください。'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {
    $statement = $pdo->prepare(
        'SELECT
            item_table.id,
            item_table.name,
            user_item_table.quantity
        FROM user_item_table
        INNER JOIN item_table
            ON item_table.id = user_item_table.item_id
        WHERE user_item_table.user_id = :user_id'
    );

    $statement->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $items = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'items' => $items
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $exception) {

    error_log($exception->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'アイテムの取得に失敗しました。'
    ], JSON_UNESCAPED_UNICODE);
}
