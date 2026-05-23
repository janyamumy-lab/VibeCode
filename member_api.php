<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ---------------------------------------------------------------------------
// DB Connection
// ---------------------------------------------------------------------------
$host   = 'localhost';
$user   = 'root';
$pass   = '';          // XAMPP default: no password
$dbname = 'members_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}
$conn->set_charset('utf8mb4');

// ---------------------------------------------------------------------------
// Validation
// ---------------------------------------------------------------------------
function validate(array $d): array {
    $errors = [];

    $username  = trim($d['username']  ?? '');
    $full_name = trim($d['full_name'] ?? '');
    $email     = trim($d['email']     ?? '');
    $password  = $d['password']       ?? '';
    $birthday  = trim($d['birthday']  ?? '');
    $gender    = trim($d['gender']    ?? '');
    $fav_color = trim($d['fav_color'] ?? '');
    $avatar    = trim($d['avatar']    ?? '');

    if ($username === '')                          $errors[] = 'Username is required';
    elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) $errors[] = 'Username: 3–30 chars, letters/numbers/underscore only';

    if ($full_name === '')                         $errors[] = 'Full name is required';
    elseif (mb_strlen($full_name) > 120)           $errors[] = 'Full name too long (max 120 chars)';

    if ($email === '')                             $errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid';

    if ($password === '')                          $errors[] = 'Password is required';
    elseif (strlen($password) < 6)                 $errors[] = 'Password must be at least 6 characters';

    if ($birthday === '')                          $errors[] = 'Birthday is required';
    else {
        $dt = DateTime::createFromFormat('Y-m-d', $birthday);
        if (!$dt || $dt->format('Y-m-d') !== $birthday) $errors[] = 'Birthday is not valid';
        elseif ($dt > new DateTime())              $errors[] = 'Birthday cannot be in the future';
    }

    $allowed_genders = ['boy', 'girl', 'other'];
    if (!in_array($gender, $allowed_genders, true)) $errors[] = 'Gender must be boy, girl, or other';

    if ($fav_color === '' || !preg_match('/^#[0-9A-Fa-f]{6}$/', $fav_color)) $errors[] = 'Favorite color must be a valid hex color';

    $allowed_avatars = ['🌟','🦄','🐶','🐱','🐸','🦊','🐼','🐨','🦁','🐯','🦋','🌈'];
    if (!in_array($avatar, $allowed_avatars, true)) $errors[] = 'Invalid avatar choice';

    return $errors;
}

// ---------------------------------------------------------------------------
// Router
// ---------------------------------------------------------------------------
$method = $_SERVER['REQUEST_METHOD'];

// POST — Register new member
if ($method === 'POST') {
    $body   = json_decode(file_get_contents('php://input'), true) ?? [];
    $errors = validate($body);

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => $errors]);
        exit;
    }

    $username  = trim($body['username']);
    $full_name = trim($body['full_name']);
    $email     = trim($body['email']);
    $password  = $body['password'];
    $birthday  = trim($body['birthday']);
    $gender    = trim($body['gender']);
    $fav_color = trim($body['fav_color']);
    $avatar    = trim($body['avatar']);

    // Check uniqueness
    $chk = $conn->prepare('SELECT id FROM members WHERE username = ? OR email = ?');
    $chk->bind_param('ss', $username, $email);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
        $chk->bind_result($existing_id);
        $chk->fetch();
        $chk->close();

        // Find which field conflicts
        $dup_errors = [];
        $u_chk = $conn->prepare('SELECT id FROM members WHERE username = ?');
        $u_chk->bind_param('s', $username);
        $u_chk->execute();
        $u_chk->store_result();
        if ($u_chk->num_rows > 0) $dup_errors[] = 'Username already taken';
        $u_chk->close();

        $e_chk = $conn->prepare('SELECT id FROM members WHERE email = ?');
        $e_chk->bind_param('s', $email);
        $e_chk->execute();
        $e_chk->store_result();
        if ($e_chk->num_rows > 0) $dup_errors[] = 'Email already registered';
        $e_chk->close();

        http_response_code(409);
        echo json_encode(['ok' => false, 'errors' => $dup_errors]);
        exit;
    }
    $chk->close();

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        'INSERT INTO members (username, full_name, email, password_hash, birthday, gender, fav_color, avatar)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssssss', $username, $full_name, $email, $hash, $birthday, $gender, $fav_color, $avatar);
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();

    http_response_code(201);
    echo json_encode([
        'ok'       => true,
        'id'       => $id,
        'username' => $username,
        'avatar'   => $avatar,
        'message'  => "Welcome, $username! 🎉"
    ]);
}

// GET — List all members (admin view, no passwords)
elseif ($method === 'GET') {
    $result = $conn->query(
        'SELECT id, username, full_name, email, birthday, gender, fav_color, avatar, created_at
         FROM members ORDER BY created_at DESC'
    );
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode(['ok' => true, 'count' => count($rows), 'data' => $rows]);
}

else {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
}

$conn->close();
