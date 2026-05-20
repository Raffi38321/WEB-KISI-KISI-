<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$db = getDB();

// Sanitize inputs
$full_name  = trim($_POST['full_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$birth_date = $_POST['birth_date'] ?? '';
$address    = trim($_POST['address'] ?? '');
$faculty    = $_POST['faculty'] ?? '';
$major      = $_POST['major'] ?? '';

if (!$full_name || !$email || !$phone || !$birth_date || !$address || !$faculty || !$major) {
    header('Location: ../index.php?error=Semua+field+wajib+diisi#daftar');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../index.php?error=Format+email+tidak+valid#daftar');
    exit;
}

// Check duplicate email
$stmt = $db->prepare("SELECT id FROM candidates WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: ../index.php?error=Email+sudah+terdaftar#daftar');
    exit;
}

// Generate unique registration number
do {
    $reg_num = generateRegNumber();
    $check = $db->prepare("SELECT id FROM candidates WHERE registration_number = ?");
    $check->execute([$reg_num]);
} while ($check->fetch());

// Insert candidate
$stmt = $db->prepare("
    INSERT INTO candidates (full_name, email, phone, birth_date, address, faculty, major, registration_number, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
");
$stmt->execute([$full_name, $email, $phone, $birth_date, $address, $faculty, $major, $reg_num]);
$candidate_id = $db->lastInsertId();

// Handle file uploads
$upload_dir = __DIR__ . '/../uploads/' . $candidate_id . '/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$doc_types = ['ktp', 'ijazah', 'raport', 'pas_foto'];
foreach ($doc_types as $doc_type) {
    $field = 'doc_' . $doc_type;
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) continue;

    $file = $_FILES[$field];

    // Validate size
    if ($file['size'] > MAX_FILE_SIZE) continue;

    // Validate type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, ALLOWED_TYPES)) continue;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $doc_type . '_' . time() . '.' . $ext;
    $dest = $upload_dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        $rel_path = 'uploads/' . $candidate_id . '/' . $filename;
        $stmt = $db->prepare("
            INSERT INTO documents (candidate_id, doc_type, file_path) VALUES (?, ?, ?)
        ");
        $stmt->execute([$candidate_id, $doc_type, $rel_path]);
    }
}

header('Location: ../index.php?success=1&reg_num=' . urlencode($reg_num) . '#daftar');
exit;
