<?php
require_once __DIR__ . '/../../config/db.php';
if (!isset($_SESSION['admin_id'])) { http_response_code(403); exit; }
header('Content-Type: application/json');
$db = getDB();
$cid = (int)($_GET['candidate_id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM documents WHERE candidate_id=? ORDER BY uploaded_at DESC");
$stmt->execute([$cid]);
echo json_encode($stmt->fetchAll());
