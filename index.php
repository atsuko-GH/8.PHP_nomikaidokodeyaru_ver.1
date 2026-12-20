<?php require_once __DIR__ . '/funcs.php'; ?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>飲み会どこでやる？</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>🍻 飲み会どこでやる？</h1>
    <p class="lead">みんなが集まりやすい駅を決めよう。<br>まずは幹事がルームを作ってください。</p>

    <form action="create_room.php" method="post" class="card">
      <label for="room_name">飲み会の名前</label>
      <input type="text" id="room_name" name="room_name" maxlength="100" placeholder="例：年末の同期会" required>
      <button type="submit">ルームを作る</button>
    </form>
  </main>
</body>
</html>
