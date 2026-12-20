# 飲み会どこでやる？ Ver.1

複数人で集まる場所（最寄り駅）を決めるためのアプリ。

## Ver.1でできること
1. 幹事がルームを作る
2. 共有URLを参加者に送る
3. 参加者が「飲み会前にいる駅」「飲み会後に帰る駅」を登録する
4. ルーム画面に参加登録の人数を表示する

※ 個人情報保護のため、入力された駅は幹事を含め誰にも表示しません。

## 今後（Ver.2以降）
- 駅名入力の候補表示（HeartRails Express API）
- 全員が集まりやすい駅の提案（所要時間・終電・乗換回数で切替）

## 使用技術
PHP / MySQL（PDO）/ HTML / CSS / JavaScript

## セットアップ
1. `sql/create_tables.sql` をDBで実行
2. `config.sample.php` をコピーして `config.php` を作り、DB接続情報を設定
   （`config.php` は `.gitignore` 済み）
