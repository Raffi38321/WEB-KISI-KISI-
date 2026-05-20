<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'cek_status':
        $query = trim($_GET['q'] ?? '');
        if (!$query) { echo json_encode(['found' => false]); exit; }
        $db = getDB();
        $stmt = $db->prepare("
            SELECT id, full_name, email, faculty, major, registration_number, status,
                   DATE_FORMAT(created_at, '%d %b %Y') as created_at
            FROM candidates
            WHERE registration_number = ? OR email = ?
            LIMIT 1
        ");
        $stmt->execute([$query, $query]);
        $row = $stmt->fetch();
        if ($row) {
            echo json_encode(['found' => true] + $row);
        } else {
            echo json_encode(['found' => false]);
        }
        break;

    case 'stats':
        $db = getDB();
        $result = [];
        foreach (['pending','document_review','accepted','rejected','enrolled','ospek_done'] as $s) {
            $st = $db->prepare("SELECT COUNT(*) as cnt FROM candidates WHERE status = ?");
            $st->execute([$s]);
            $result[$s] = (int)$st->fetchColumn();
        }
        $total = $db->query("SELECT COUNT(*) FROM candidates")->fetchColumn();
        $result['total'] = (int)$total;
        echo json_encode($result);
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
}
