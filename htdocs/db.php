<?php
$pdo = new PDO(
    'mysql:host=mysql;dbname=game_db;charset=utf8mb4',
    'game_user',
    'data',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

?>