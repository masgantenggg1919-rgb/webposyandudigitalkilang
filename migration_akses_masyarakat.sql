-- Jalankan pada phpMyAdmin untuk database posyandu_digital.
-- Skrip aman dijalankan ulang: hanya menambahkan objek yang belum ada.
USE posyandu_digital;

SET @db = DATABASE();

SET @sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA=@db AND TABLE_NAME='participants' AND COLUMN_NAME='user_id') = 0,
  'ALTER TABLE participants ADD COLUMN user_id INT NULL AFTER id',
  'SELECT ''Kolom participants.user_id sudah tersedia'' AS info'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(
  (SELECT COUNT(*) FROM information_schema.STATISTICS
   WHERE TABLE_SCHEMA=@db AND TABLE_NAME='participants' AND INDEX_NAME='idx_participants_user_id') = 0,
  'ALTER TABLE participants ADD INDEX idx_participants_user_id (user_id)',
  'SELECT ''Index idx_participants_user_id sudah tersedia'' AS info'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(
  (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
   WHERE CONSTRAINT_SCHEMA=@db AND TABLE_NAME='participants'
     AND CONSTRAINT_NAME='fk_participants_user' AND CONSTRAINT_TYPE='FOREIGN KEY') = 0,
  'ALTER TABLE participants ADD CONSTRAINT fk_participants_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL',
  'SELECT ''Foreign key fk_participants_user sudah tersedia'' AS info'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
