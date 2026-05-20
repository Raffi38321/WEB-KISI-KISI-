<?php
// =============================================
// DATABASE CONFIGURATION
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '877021');
define('DB_NAME', 'university_admission');
define('DB_PORT', 3306);

// App Config
define('APP_NAME', 'UNIV Admissions');
define('APP_URL', 'http://localhost/university-admission');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'application/pdf']);

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

function generateRegNumber(): string {
    $year = date('Y');
    $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    return "REG-{$year}-{$random}";
}

function formatRupiah(float $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function getStatusBadge(string $status): array {
    return match($status) {
        'pending'         => ['label' => 'Menunggu',       'color' => 'bg-yellow-400 text-black'],
        'document_review' => ['label' => 'Seleksi Berkas', 'color' => 'bg-blue-400 text-black'],
        'accepted'        => ['label' => 'Diterima',       'color' => 'bg-green-400 text-black'],
        'rejected'        => ['label' => 'Ditolak',        'color' => 'bg-red-400 text-black'],
        'enrolled'        => ['label' => 'Terdaftar',      'color' => 'bg-purple-400 text-black'],
        'ospek_done'      => ['label' => 'Ospek Selesai',  'color' => 'bg-orange-400 text-black'],
        default           => ['label' => 'Unknown',        'color' => 'bg-gray-400 text-black'],
    };
}

session_start();
