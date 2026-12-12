-- Выполните этот код, находясь на сервере MySQL-8.4:3306
CREATE DATABASE IF NOT EXISTS guestbook CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE guestbook;

CREATE TABLE IF NOT EXISTS messages (
  id int NOT NULL AUTO_INCREMENT,
  name varchar(100) NOT NULL,
  message text NOT NULL,
  time datetime NOT NULL,
  PRIMARY KEY (id)
);