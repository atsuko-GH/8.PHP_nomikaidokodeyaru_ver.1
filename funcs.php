<?php
require_once __DIR__ . '/config.php';

// XSS対策
function h($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// DB接続
function db_conn() {
    try {
        $dsn = 'mysql:dbname=' . DB_NAME . ';charset=utf8mb4;host=' . DB_HOST;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        exit('DB接続エラー：' . h($e->getMessage()));
    }
}

// エラー表示して終了
function sql_error($e) {
    exit('SQLエラー：' . h($e->getMessage()));
}

// リダイレクト
function redirect($path) {
    header('Location: ' . $path);
    exit();
}
