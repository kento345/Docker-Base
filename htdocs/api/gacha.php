<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

session_start();

header('Content-Type: application/json; charset=UTF-8');

function sendResponse(int $status, array $data): never
{
    http_response_code($status);

    echo json_encode($data, JSON_UNESCAPED_UNICODE);

    exit;
}

// POST以外は禁止
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, [
        'success' => false,
        'message' => '不正なリクエストです。'
    ]);
}

// ログイン確認
if (!isset($_SESSION['user']['id'])) {
    sendResponse(401, [
        'success' => false,
        'message' => 'ログインしてください。'
    ]);
}

// CSRF確認
$csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

if (
    !is_string($csrfToken) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    sendResponse(403, [
        'success' => false,
        'message' => '不正なリクエストです。'
    ]);
}

try {
    // トランザクション開始
    $pdo->beginTransaction();

    // 抽選対象のアイテムを取得
    $statement = $pdo->query(
        'SELECT id, name FROM item_table'
    );

    $items = $statement->fetchAll(PDO::FETCH_ASSOC);

    if ($items === []) {
        throw new RuntimeException('アイテムが登録されていません。');
    }

    // ランダム抽選
    $index = random_int(0, count($items) - 1);

    $item = $items[$index];

    // 所持アイテムに追加
    $insert = $pdo->prepare(
        'INSERT INTO user_item_table
            (user_id, item_id, quantity)
         VALUES
            (:user_id, :item_id, 1)
         ON DUPLICATE KEY UPDATE
            quantity = quantity + 1'
    );

    $insert->execute([
        'user_id' => $_SESSION['user']['id'],
        'item_id' => $item['id']
    ]);

    // DB処理を確定
    $pdo->commit();

    sendResponse(200, [
        'success' => true,
        'item' => [
            'id' => (int)$item['id'],
            'name' => $item['name']
        ],
        'message' => $item['name'] . 'を獲得しました！'
    ]);

} catch (Throwable $exception) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($exception->getMessage());

    sendResponse(500, [
        'success' => false,
        'message' => 'ガチャに失敗しました。'
    ]);
}