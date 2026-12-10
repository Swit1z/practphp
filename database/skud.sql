CREATE DATABASE IF NOT EXISTS mvc DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE mvc;

DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS cards;
DROP TABLE IF EXISTS turnstiles;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    surname VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    middlename VARCHAR(100) DEFAULT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(32) NOT NULL,
    role VARCHAR(50) NOT NULL,
    token VARCHAR(32) DEFAULT NULL
);

CREATE TABLE cards (
    id_card INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    type VARCHAR(30) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'активен',
    photo VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (id_user) REFERENCES users (id_user) ON DELETE CASCADE
);

CREATE TABLE turnstiles (
    id_turnstile INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    at_work TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE events (
    id_event INT AUTO_INCREMENT PRIMARY KEY,
    id_card INT NOT NULL,
    id_turnstile INT NOT NULL,
    date_time DATETIME NOT NULL,
    direction VARCHAR(20) NOT NULL,
    admission VARCHAR(30) NOT NULL,
    FOREIGN KEY (id_card) REFERENCES cards (id_card) ON DELETE CASCADE,
    FOREIGN KEY (id_turnstile) REFERENCES turnstiles (id_turnstile) ON DELETE CASCADE
);

INSERT INTO users (surname, name, middlename, login, password, role) VALUES
('Шмидт', 'Владимир', 'Викторович', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'администратор'),
('Иванов', 'Иван', 'Иванович', 'security', 'e10adc3949ba59abbe56e057f20f883e', 'служба безопасности');

INSERT INTO cards (id_user, type, status, photo) VALUES
(2, 'постоянный', 'активен', NULL);

INSERT INTO turnstiles (name, at_work) VALUES
('Турникет №1 (главный вход)', 1),
('Турникет №2 (КПП)', 1);

INSERT INTO events (id_card, id_turnstile, date_time, direction, admission) VALUES
(1, 1, '2026-03-30 08:12:00', 'вход', 'разрешён'),
(1, 2, '2026-03-30 17:41:00', 'выход', 'разрешён'),
(1, 1, '2026-03-31 08:05:00', 'вход', 'разрешён'),
(1, 2, '2026-03-31 17:35:00', 'выход', 'разрешён');
