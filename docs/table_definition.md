# 飲み会どこでやる？ Ver.1 テーブル定義書

2026-12-20

## 概要

Ver.1 のデータベースは、ルームを管理する `rooms` と、参加者の入力を保存する `participants` の2テーブルで構成する。

| 項目 | ローカル（XAMPP） | 本番（さくら） |
| --- | --- | --- |
| DBMS | MySQL / MariaDB | MySQL 8.0 |
| データベース名 | `nomikai_db` | `kumonoue_nomikai` |
| 文字コード | utf8mb4 | utf8mb4 |
| ストレージエンジン | InnoDB | InnoDB |
| テーブル作成SQL | `sql/create_tables.sql` | `sql/create_tables.sql` |

| テーブル名 | 論理名 | 役割 |
| --- | --- | --- |
| `rooms` | ルーム | 幹事が作る飲み会ごとの部屋。共有URLのもとになる |
| `participants` | 参加者 | 参加者が入力した出発駅・帰宅駅。1行が参加者1人分 |

## rooms（ルーム）

幹事がルームを作るたびに1行増える。URLには連番の `id` ではなく、推測されにくい `room_code` を使う。

| No | カラム名 | 論理名 | データ型 | NULL | キー | 初期値 | 説明 |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | `id` | ルームID | INT | NOT NULL | PK | AUTO_INCREMENT | 連番。テーブルの中だけで使い、画面には出さない |
| 2 | `room_code` | ルームコード | VARCHAR(32) | NOT NULL | UNIQUE | なし | `bin2hex(random_bytes(8))` で作る16文字の英数字。共有URL（`room.php?code=…`）に使う |
| 3 | `room_name` | 飲み会名 | VARCHAR(100) | NOT NULL | | なし | 幹事が入力する（例：年末の同期会） |
| 4 | `created_at` | 作成日時 | DATETIME | NOT NULL | | なし | 登録時に `NOW()` を入れる |

- 登録：`create_room.php`
- 参照：`room.php`、`insert.php`（`room_code` でルームを探す）

## participants（参加者）

参加者が駅を登録するたびに1行増える。どのルームの参加者かは `room_id` で `rooms.id` とつなぐ。

| No | カラム名 | 論理名 | データ型 | NULL | キー | 初期値 | 説明 |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | `id` | 参加者ID | INT | NOT NULL | PK | AUTO_INCREMENT | 連番 |
| 2 | `room_id` | ルームID | INT | NOT NULL | FK → `rooms.id` | なし | 参加するルーム。ルームを削除すると、その参加者の行も消える（`ON DELETE CASCADE`） |
| 3 | `depart_station` | 出発駅 | VARCHAR(50) | NOT NULL | | なし | 飲み会の前にいる場所の最寄り駅（自由入力） |
| 4 | `return_station` | 帰宅駅 | VARCHAR(50) | NOT NULL | | なし | 飲み会の後に帰る場所の最寄り駅（自由入力） |
| 5 | `created_at` | 登録日時 | DATETIME | NOT NULL | | なし | 登録時に `NOW()` を入れる |

- 登録：`insert.php`
- 参照：`room.php`（`SELECT COUNT(*)` で人数だけを取り出す。駅のカラムは画面に出さない）

## リレーションと個人情報の扱い

```mermaid
erDiagram
    rooms ||--o{ participants : "1つのルームに参加者が0人以上"
    rooms {
        INT id PK
        VARCHAR(32) room_code UK
        VARCHAR(100) room_name
        DATETIME created_at
    }
    participants {
        INT id PK
        INT room_id FK
        VARCHAR(50) depart_station "誰にも表示しない"
        VARCHAR(50) return_station "誰にも表示しない"
        DATETIME created_at
    }
```

`rooms` 1行に対して `participants` が0行以上つながる（1対多）。

- **駅は誰にも表示しない**：`depart_station` と `return_station` は幹事を含めて画面に出さない。`room.php` が読むのは `COUNT(*)`（人数）だけ。
- **URLから他人のルームを開けない**：共有URLには連番の `id` ではなく、推測されにくい `room_code` を使う。
- **SQLインジェクション対策**：登録・参照はすべて `prepare` と `bindValue` で行う。
- **データの消し方**：ルームの行を消すと、そのルームの参加者の行も自動で消える（`ON DELETE CASCADE`）。Ver.1 には消す画面がないので、phpMyAdmin から消す。

## Ver.2 以降で追加するカラムの候補

フロー図（`docs/nomikai_flow.png`）の検討事項から、テーブルに足す必要がありそうなものを挙げる。どれも仕様を決めてから追加する。

| テーブル | カラム名（案） | データ型（案） | 目的 |
| --- | --- | --- | --- |
| `rooms` | `event_date` | DATE | 飲み会の日付。終電の計算に必要 |
| `rooms` | `end_time` | TIME | 飲み会の終了予定時刻 |
| `rooms` | `deadline_at` | DATETIME | 回答の締切 |
| `rooms` | `expires_at` | DATETIME | ルームの有効期限。過ぎたら参加者のデータを消す |
| `rooms` | `admin_token` | VARCHAR(64) | 幹事だけが提案結果や締切の設定を開くための鍵 |
| `participants` | `edit_token` | VARCHAR(64) | 参加者が自分の入力を修正・取消するための鍵 |
| `participants` | `depart_station_code` / `return_station_code` | VARCHAR(20) | 駅名候補APIで選んだ駅のコード。表記ゆれを防ぐ |
| `participants` | `updated_at` | DATETIME | 修正した日時 |

提案結果（候補駅ごとの所要時間・終電・乗換回数）は、その場で計算して表示するか、新しいテーブルに保存するかを Ver.2 で決める。
