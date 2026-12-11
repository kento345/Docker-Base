<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

session_start();

$error = '';
$userName = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    //inputのnameを保存
    $userName = trim((string)($_POST['name'] ?? ''));

    if($userName === ''){
        $error = 'ユーザ名を入力してください。';
    }else if(mb_strlen($userName) > 20){
        $error = 'ユーザ名は20十文字以内で入力してください。';
    }else{
    try{
        $statement = $pdo->prepare('SELECT id FROM user_table WHERE name = :name LIMIT 1');
        $statement->execute(['name' => $userName]);
        $userId = $statement->fetchColumn();

        if($userId === false){
            $insert = $pdo->prepare(
                'INSERT INTO user_table (name) VALUES (:name)'
            );
            $insert->execute(['name' => $userName]);
            $userId = $pdo->lastInsertId();
        }
    }catch(PDOException $exception){
        error_log('Failed to register user name: ' . $exception->getMessage());
        $error = 'ユーザ名の登録に失敗しました。';
    }

    if($error === ''){
        $_SESSION['user'] = [
        'id' => (int)$userId,    
        'name' => $userName,
        ];

        session_regenerate_id(true);
        header('Location: main.php');
        exit;
    }
   }
}
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
</head>
<body>
    <h1>ログイン<h1>

    <?php if($error !== ''): ?>
        <p><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            ユーザ名
            <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($userName,ENT_QUOTES, 'UTF-8') ?>"
            maxlength="20"
            required
            >
        </label>
        <button type="submit">ログイン</button>
    </form>
</body>
</html>

