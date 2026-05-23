CREATE DATABASE IF NOT EXISTS members_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE members_db;

CREATE TABLE IF NOT EXISTS members (
    id            INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    birthday      DATE         NOT NULL,
    gender        ENUM('boy','girl','other') NOT NULL DEFAULT 'other',
    fav_color     VARCHAR(20)  NOT NULL DEFAULT '#FF6B6B',
    avatar        VARCHAR(10)  NOT NULL DEFAULT '🌟',
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
