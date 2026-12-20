<?php
require_once __DIR__ . '/funcs.php';

$code = $_GET['code'] ?? '';
$pdo = db_conn();

// ルーム取得
$stmt = $pdo->prepare('SELECT id, room_name FROM rooms WHERE room_code = :code');
$stmt->bindValue(':code', $code, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (PDOException $e) {
    sql_error($e);
}
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    exit('ルームが見つかりません。URLを確認してください。');
}

// 参加者数のみ取得（駅は誰にも表示しない）
$stmt = $pdo->prepare('SELECT COUNT(*) FROM participants WHERE room_id = :room_id');
$stmt->bindValue(':room_id', $room['id'], PDO::PARAM_INT);
$stmt->execute();
$count = (int)$stmt->fetchColumn();

// 共有用URL
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$share_url = $scheme . '://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?') . '?code=' . urlencode($code);

$created = isset($_GET['created']);
$done = isset($_GET['done']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($room['room_name']) ?> | 飲み会どこでやる？</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>🍻 <?= h($room['room_name']) ?></h1>

    <?php if ($created): ?>
      <div class="card notice">
        <p>ルームを作りました！このURLを参加者に送ってください。</p>
        <div class="share">
          <input type="text" id="share_url" value="<?= h($share_url) ?>" readonly>
          <button type="button" id="copy_btn">コピー</button>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($done): ?>
      <div class="card success">登録しました。ありがとうございます！</div>
    <?php endif; ?>

    <div class="card count">
      <p>現在の参加登録</p>
      <p class="num"><?= $count ?><span>人</span></p>
      <p class="note">※ 入力された駅は、幹事を含め誰にも表示されません。</p>
    </div>

    <form action="insert.php" method="post" class="card">
      <h2>あなたの駅を入力</h2>
      <input type="hidden" name="code" value="<?= h($code) ?>">

      <label for="depart_station">飲み会の前にいる場所の最寄り駅</label>
      <input type="text" id="depart_station" name="depart_station" maxlength="50" placeholder="例：渋谷" required>

      <label for="return_station">飲み会の後に帰る場所の最寄り駅</label>
      <input type="text" id="return_station" name="return_station" maxlength="50" placeholder="例：吉祥寺" required>

      <button type="submit">登録する</button>
    </form>

    <p class="back"><a href="index.php">新しいルームを作る</a></p>
  </main>

  <script>
    const btn = document.getElementById('copy_btn');
    if (btn) {
      btn.addEventListener('click', () => {
        const input = document.getElementById('share_url');
        input.select();
        navigator.clipboard.writeText(input.value).then(() => {
          btn.textContent = 'コピーしました';
        });
      });
    }
  </script>
</body>
</html>
