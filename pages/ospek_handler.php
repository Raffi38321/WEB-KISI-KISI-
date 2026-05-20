<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$db = getDB();
$candidate_id = (int)($_POST['candidate_id'] ?? 0);
$batch        = trim($_POST['ospek_batch'] ?? '');
$group        = (int)($_POST['group_number'] ?? 0) ?: null;

if (!$candidate_id || !$batch) {
    echo json_encode(['success' => false, 'error' => 'Data tidak lengkap']);
    exit;
}

// Verify candidate is enrolled/accepted
$stmt = $db->prepare("SELECT id, status FROM candidates WHERE id = ? AND status IN ('enrolled','accepted')");
$stmt->execute([$candidate_id]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Kandidat tidak valid atau belum melakukan daftar ulang']);
    exit;
}

// Check already registered
$check = $db->prepare("SELECT id FROM ospek WHERE candidate_id = ?");
$check->execute([$candidate_id]);
if ($check->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Kamu sudah terdaftar ospek sebelumnya']);
    exit;
}

$stmt = $db->prepare("INSERT INTO ospek (candidate_id, ospek_batch, group_number) VALUES (?, ?, ?)");
$stmt->execute([$candidate_id, $batch, $group]);

// Update status to ospek_done
$db->prepare("UPDATE candidates SET status='ospek_done' WHERE id=?")->execute([$candidate_id]);

echo json_encode(['success' => true, 'batch' => $batch, 'group_number' => $group]);
