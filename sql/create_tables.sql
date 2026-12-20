-- 飲み会どこでやる？ Ver.1 テーブル作成SQL
-- ローカル(XAMPP): 先に「nomikai_db」というDBを作り、そのDBを選んでから実行
-- さくら: コントロールパネルで作ったDBを選んでから実行

CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_code VARCHAR(32) NOT NULL UNIQUE,
  room_name VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE participants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  depart_station VARCHAR(50) NOT NULL,
  return_station VARCHAR(50) NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
