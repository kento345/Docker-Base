<?php
require_once __DIR__ . '/db.php';
session_start();

if (!isset($_SESSION['user']['id'])) {
    header('Location: index.php');
    exit;
}

$statement = $pdo->prepare(
    'SELECT item_table.name, user_item_table.quantity
     FROM user_item_table
     JOIN item_table ON item_table.id = user_item_table.item_id
     WHERE user_item_table.user_id = :user_id'
);
$statement->execute(['user_id' => $_SESSION['user']['id']]);
$items = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<h1><?= htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8') ?>さんの所持アイテム</h1>

<?php if ($items === []): ?>
    <p>所持アイテムはありません。</p>
<?php else: ?>
    <ul>
        <?php foreach ($items as $item): ?>
            <li>
                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>:
                <?= (int)$item['quantity'] ?>個
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="gacha.php">
    <button type="submit">ガチャを引く</button>
</form>