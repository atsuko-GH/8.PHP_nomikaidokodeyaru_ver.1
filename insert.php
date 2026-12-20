<?php
require_once __DIR__ . '/funcs.php';

// 1. POSTデータ取得
$code = $_POST['code'] ?? '';
$depart = trim($_POST['depart_station'] ?? '');
$return = trim($_POST['return_station'] ?? '');

if ($depart === '' || $return === '' || mb_strlen($depart) > 50 || mb_strlen($return) > 50) {
    redirect('room.php?code=' . urlencode($code));
}

$pdo = db_conn();

// 2. ルームの存在確認
$stmt = $pdo->prepare('SELECT id FROM rooms WHERE room_code = :code');
$stmt->bindValue(':code', $code, PDO::PARAM_STR);
$stmt->execute();
$room_id = $stmt->fetchColumn();
if (!$room_id) {
    exit('ルームが見つかりません。');
}

// 3. 参加者を登録
$sql = 'INSERT INTO participants (room_id, depart_station, return_station, created_at)
        VALUES (:room_id, :depart, :return, NOW())';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':room_id', $room_id, PDO::PARAM_INT);
$stmt->bindValue(':depart', $depart, PDO::PARAM_STR);
$stmt->bindValue(':return', $return, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (PDOException $e) {
    sql_error($e);
}

// 4. ルーム画面へ戻る
redirect('room.php?code=' . urlencode($code) . '&done=1');
