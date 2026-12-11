<?php
require_once __DIR__ . '/db.php';

session_start();

if (!isset($_SESSION['user']['id'])) {
    header('Location: index.php');
    exit;
}

// CSRF対策用トークン
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <title>メイン画面</title>
</head>
<body>

    <h1>
        <?= htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8') ?>
        さんのマイページ
    </h1>

    <h2>所持アイテム</h2>

    <ul id="item-list">
        <li>読み込み中...</li>
    </ul>

    <h2>ガチャ</h2>

    <button id="gacha-button">
        ガチャを引く
    </button>

    <p id="gacha-result"></p>

    <script src="js/main.js"></script>
    <script src="js/gacha.js"></script>

</body>
</html>