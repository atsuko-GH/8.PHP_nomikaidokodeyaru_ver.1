<?php
// このファイルをコピーして config.php を作り、接続情報を書き換えてください。
// config.php は .gitignore で GitHub に上げないようにしています。

// --- ローカル(XAMPP)の例 ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'nomikai_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- さくらサーバーの例（コントロールパネルで確認した値に置き換え）---
// define('DB_HOST', 'mysqlXXXX.db.sakura.ne.jp');
// define('DB_NAME', 'アカウント名_nomikai');
// define('DB_USER', 'アカウント名');
// define('DB_PASS', 'DBのパスワード');
