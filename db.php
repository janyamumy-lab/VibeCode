<?php
/**
 * db.php — Shared database helper
 *
 * Works on both XAMPP (localhost / no password) and Railway (env vars).
 *
 * Railway MySQL plugin injects:
 *   MYSQLHOST · MYSQLPORT · MYSQLUSER · MYSQLPASSWORD · MYSQLDATABASE
 *
 * XAMPP fallback:
 *   localhost · 3306 · root · (empty) · members_db
 */

function _dbParams(): array {
    return [
        'host' => getenv('MYSQLHOST')     ?: getenv('DB_HOST')     ?: 'localhost',
        'port' => (int)(getenv('MYSQLPORT') ?: getenv('DB_PORT')   ?: 3306),
        'user' => getenv('MYSQLUSER')     ?: getenv('DB_USER')     ?: 'root',
        'pass' => getenv('MYSQLPASSWORD') ?: getenv('DB_PASSWORD') ?: '',
        'name' => getenv('MYSQLDATABASE') ?: getenv('DB_NAME')     ?: 'members_db',
    ];
}

/**
 * For API endpoints — sends JSON error and exits on failure.
 */
function getDB(): mysqli {
    $p = _dbParams();
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli($p['host'], $p['user'], $p['pass'], $p['name'], $p['port']);
    if ($conn->connect_error) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['ok' => false, 'error' => 'DB connection failed: ' . $conn->connect_error]);
        exit;
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

/**
 * For HTML pages — returns null on failure so pages can show a friendly message.
 */
function tryDB(): ?mysqli {
    $p = _dbParams();
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @new mysqli($p['host'], $p['user'], $p['pass'], $p['name'], $p['port']);
    if (!$conn || $conn->connect_error) return null;
    $conn->set_charset('utf8mb4');
    return $conn;
}

/**
 * Create all required tables if they don't exist.
 * Called once per request — safe to run on every boot.
 */
function ensureSchema(mysqli $conn): void {
    $conn->query("CREATE TABLE IF NOT EXISTS members (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $conn->query("CREATE TABLE IF NOT EXISTS game_scores (
        id          INT      NOT NULL AUTO_INCREMENT PRIMARY KEY,
        player_name VARCHAR(100) NOT NULL,
        category    ENUM('farm','wild','ocean') NOT NULL,
        stars       TINYINT  NOT NULL DEFAULT 1,
        pairs_found TINYINT  NOT NULL DEFAULT 0,
        attempts    SMALLINT NOT NULL DEFAULT 0,
        time_sec    SMALLINT NOT NULL DEFAULT 0,
        played_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_player   (player_name),
        INDEX idx_category (category)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}
