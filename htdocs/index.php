<?php
declare(strict_types=1);

session_start();

$error = '';
$userName = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $userName = trim((string)($_POST['name'] ?? ''));

    if($userName === ''){
        $error = 'ユーザ名を入力してください。';
    }else if(mb_strlen($userName) > 20){
        $error = 'ユーザ名は20十文字以内で入力してください。';
    }else{
        $_SESSION['user'] =[
            'name' => $userName,
        ];

        session_regenerate_id(true);


        header('Location: main.php');
        exit;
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

