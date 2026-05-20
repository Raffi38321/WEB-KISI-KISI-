<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$db = getDB();
$candidate_id   = (int)($_POST['candidate_id'] ?? 0);
$payment_method = $_POST['payment_method'] ?? '';
$amount         = (float)($_POST['amount'] ?? 0);
$notes          = trim($_POST['notes'] ?? '');

if (!$candidate_id || !$payment_method || $amount <= 0) {
    echo json_encode(['success' => false, 'error' => 'Data tidak lengkap']);
    exit;
}

// Verify candidate is accepted
$stmt = $db->prepare("SELECT id, status FROM candidates WHERE id = ?");
$stmt->execute([$candidate_id]);
$candidate = $stmt->fetch();

if (!$candidate || $candidate['status'] !== 'accepted') {
    echo json_encode(['success' => false, 'error' => 'Kandidat tidak valid atau belum diterima']);
    exit;
}

// Handle proof upload
$proof_path = null;
if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['payment_proof'];
    if ($file['size'] > MAX_FILE_SIZE) {
        echo json_encode(['success' => false, 'error' => 'File terlalu besar (maks 5MB)']);
        exit;
    }
    $upload_dir = __DIR__ . '/../uploads/payments/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'pay_' . $candidate_id . '_' . time() . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
        $proof_path = 'uploads/payments/' . $filename;
    }
}

$stmt = $db->prepare("
    INSERT INTO payments (candidate_id, amount, payment_method, payment_proof, notes, status)
    VALUES (?, ?, ?, ?, ?, 'pending')
");
$stmt->execute([$candidate_id, $amount, $payment_method, $proof_path, $notes]);

echo json_encode(['success' => true]);
