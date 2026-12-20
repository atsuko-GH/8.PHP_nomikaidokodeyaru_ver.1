<?php
require_once __DIR__ . '/funcs.php';

// 1. POSTデータ取得
$room_name = trim($_POST['room_name'] ?? '');
if ($room_name === '' || mb_strlen($room_name) > 100) {
    redirect('index.php');
}

// 2. 推測されにくいルームコードを発行
$room_code = bin2hex(random_bytes(8));

// 3. DB登録
$pdo = db_conn();
$sql = 'INSERT INTO rooms (room_code, room_name, created_at) VALUES (:room_code, :room_name, NOW())';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':room_code', $room_code, PDO::PARAM_STR);
$stmt->bindValue(':room_name', $room_name, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (PDOException $e) {
    sql_error($e);
}

// 4. ルーム画面へ（作成直後フラグ付き）
redirect('room.php?code=' . urlencode($room_code) . '&created=1');
