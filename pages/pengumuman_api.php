<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$db = getDB();
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 15;
$offset = ($page - 1) * $per_page;

$where = '1=1';
$params = [];
if ($q) {
    $where .= ' AND (full_name LIKE ? OR registration_number LIKE ? OR email LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}

$total = $db->prepare("SELECT COUNT(*) FROM candidates WHERE $where");
$total->execute($params);
$total_count = (int)$total->fetchColumn();

$stmt = $db->prepare("
    SELECT full_name, registration_number, email, faculty, major, status,
           DATE_FORMAT(created_at, '%d %b %Y') as created_at
    FROM candidates WHERE $where
    ORDER BY created_at DESC
    LIMIT $per_page OFFSET $offset
");
$stmt->execute($params);
$data = $stmt->fetchAll();

echo json_encode([
    'data' => $data,
    'total' => $total_count,
    'page' => $page,
    'per_page' => $per_page,
]);
