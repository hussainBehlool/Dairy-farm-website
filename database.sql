-- DayFresh Dairy Farm - contact form database
-- Optional: db.php creates this automatically, but you can also import this
-- file in phpMyAdmin (http://localhost/phpmyadmin) or with:
--   mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS dayfresh_dairy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE dayfresh_dairy;

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL DEFAULT '',
  topic VARCHAR(60) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
