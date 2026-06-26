CREATE DATABASE IF NOT EXISTS `stop_do_jonta`;

USE `stop_do_jonta`;

CREATE TABLE IF NOT EXISTS `players` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `picture` varchar(30) NOT NULL,
  `nickname` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS `boards` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `max_time` int(11) NOT NULL COMMENT 'in seconds',
  `id_player` int(11) NOT NULL,
  FOREIGN KEY (id_player) REFERENCES players(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `themes` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(50) NOT NULL,
  `id_board` int(11) NOT NULL,
  FOREIGN KEY (id_board) REFERENCES boards(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `id_board` int(11) NOT NULL,
  FOREIGN KEY (id_player) REFERENCES players(id) ON DELETE CASCADE,
  FOREIGN KEY (id_board) REFERENCES boards(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `sessions_conn_players` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `id_session` int(11) NOT NULL,
  `id_player` int(11) NOT NULL,
  FOREIGN KEY (id_session) REFERENCES sessions(id) ON DELETE CASCADE,
  FOREIGN KEY (id_player) REFERENCES players(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `sessions_times` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `start` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `end` DATETIME NOT NULL DEFAULT NULL,
  `letter` char(1) NOT NULL,
  `id_session` int(11) NOT NULL,
  FOREIGN KEY (id_session) REFERENCES sessions(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `sessions_times_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `answer` varchar(255) NOT NULL DEFAULT '<<--->>',
  `status` enum('correct', 'equals', 'incorrect') NOT NULL,
  `id_theme` int(11) NOT NULL,
  `id_session_time` int(11) NOT NULL,
  `id_session_player` int(11) NOT NULL,
  FOREIGN KEY (id_theme) REFERENCES themes(id) ON DELETE CASCADE,
  FOREIGN KEY (id_session_time) REFERENCES sessions_times(id) ON DELETE CASCADE,
  FOREIGN KEY (id_session_player) REFERENCES sessions_conn_players(id) ON DELETE CASCADE
);