<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ---------------------------------------------------------------------------
// การเชื่อมต่อ MySQL (แก้รหัสผ่านตรงนี้)
// ---------------------------------------------------------------------------
$host   = 'localhost';
$user   = 'root';
$pass   = '';          // XAMPP ค่าเริ่มต้นไม่มีรหัสผ่าน
$dbname = 'survey_db';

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
function validate($data) {
    $errors = [];
    $name   = trim($data['name']   ?? '');
    $email  = trim($data['email']  ?? '');
    $mobile = trim($data['mobile'] ?? '');

    if ($name === '')                          $errors[] = 'name is required';
    elseif (mb_strlen($name) > 120)            $errors[] = 'name must be 120 characters or fewer';

    if ($email === '')                         $errors[] = 'email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'email is not valid';

    if ($mobile === '')                        $errors[] = 'mobile is required';
    elseif (!preg_match('/^[\d\s\-()+.]{7,20}$/', $mobile)) $errors[] = 'mobile must be 7–20 digits';

    return $errors;
}

// ---------------------------------------------------------------------------
// Router
// ---------------------------------------------------------------------------
$method = $_SERVER['REQUEST_METHOD'];

// POST /api.php — บันทึกข้อมูล
if ($method === 'POST') {
    $body   = json_decode(file_get_contents('php://input'), true) ?? [];
    $errors = validate($body);

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => $errors]);
        exit;
    }

    $name   = trim($body['name']);
    $email  = trim($body['email']);
    $mobile = trim($body['mobile']);

    $stmt = $conn->prepare('INSERT INTO responses (name, email, mobile) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $email, $mobile);
    $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();

    http_response_code(201);
    echo json_encode(['ok' => true, 'id' => $id]);
}

// GET /api.php — ดึงข้อมูลทั้งหมด
elseif ($method === 'GET') {
    $result = $conn->query('SELECT id, name, email, mobile, created_at FROM responses ORDER BY created_at DESC');
    $rows   = [];

    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    echo json_encode(['ok' => true, 'data' => $rows]);
}

// DELETE /api.php — ลบทั้งหมด
elseif ($method === 'DELETE') {
    $conn->query('DELETE FROM responses');
    echo json_encode(['ok' => true, 'deleted' => $conn->affected_rows]);
}

else {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
}

$conn->close();
