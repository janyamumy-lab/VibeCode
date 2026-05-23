<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// DB Connection (reads env vars on Railway, falls back to XAMPP defaults)
require_once __DIR__ . '/db.php';
$conn = getDB();
ensureSchema($conn);

$method = $_SERVER['REQUEST_METHOD'];
$action = trim($_GET['action'] ?? '');

/* ─ POST  save score ─────────────────────────────────────── */
if ($method === 'POST') {
    $b        = json_decode(file_get_contents('php://input'), true) ?? [];
    $player   = trim($b['player_name'] ?? '');
    $category = trim($b['category']    ?? '');
    $stars    = max(1, min(3, (int)($b['stars']       ?? 1)));
    $pairs    = max(0,         (int)($b['pairs_found'] ?? 0));
    $attempts = max(0,         (int)($b['attempts']    ?? 0));
    $time_sec = max(0,         (int)($b['time_sec']    ?? 0));

    if (!$player || !in_array($category, ['farm','wild','ocean'])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'player_name and valid category required']);
        exit;
    }

    $s = $conn->prepare(
        'INSERT INTO game_scores (player_name,category,stars,pairs_found,attempts,time_sec)
         VALUES (?,?,?,?,?,?)'
    );
    $s->bind_param('ssiiii', $player, $category, $stars, $pairs, $attempts, $time_sec);
    $s->execute();
    http_response_code(201);
    echo json_encode(['ok' => true, 'id' => $s->insert_id]);
    $s->close();
}

/* ─ GET members ──────────────────────────────────────────── */
elseif ($action === 'members') {
    $r    = $conn->query('SELECT username, avatar FROM members ORDER BY username');
    $rows = [];
    while ($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode(['ok' => true, 'members' => $rows]);
}

/* ─ GET progress?player=xxx ──────────────────────────────── */
elseif ($action === 'progress') {
    $player = trim($_GET['player'] ?? '');
    if (!$player) { echo json_encode(['ok'=>false,'error'=>'player required']); exit; }

    $s = $conn->prepare(
        'SELECT category, MAX(stars) best_stars, COUNT(*) games, MIN(time_sec) best_time
         FROM game_scores WHERE player_name=? GROUP BY category'
    );
    $s->bind_param('s', $player);
    $s->execute();
    $progress = [];
    $res = $s->get_result();
    while ($r = $res->fetch_assoc()) $progress[$r['category']] = $r;
    $s->close();

    $s = $conn->prepare(
        'SELECT category, stars, attempts, time_sec, played_at
         FROM game_scores WHERE player_name=? ORDER BY played_at DESC LIMIT 20'
    );
    $s->bind_param('s', $player);
    $s->execute();
    $history = [];
    $res = $s->get_result();
    while ($r = $res->fetch_assoc()) $history[] = $r;
    $s->close();

    echo json_encode(['ok' => true, 'progress' => $progress, 'history' => $history]);
}

/* ─ GET leaderboard?category=farm ───────────────────────── */
elseif ($action === 'leaderboard') {
    $cat = in_array($_GET['category'] ?? '', ['farm','wild','ocean']) ? $_GET['category'] : 'farm';
    $s   = $conn->prepare(
        'SELECT player_name, MAX(stars) best_stars, MIN(time_sec) best_time, COUNT(*) plays
         FROM game_scores WHERE category=?
         GROUP BY player_name ORDER BY best_stars DESC, best_time ASC LIMIT 10'
    );
    $s->bind_param('s', $cat);
    $s->execute();
    $rows = [];
    $res  = $s->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $s->close();
    echo json_encode(['ok' => true, 'data' => $rows]);
}

else {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Unknown request']);
}

$conn->close();
