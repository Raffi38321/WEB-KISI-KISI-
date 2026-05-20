<?php
require_once __DIR__ . '/../../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && $admin['password']==$password) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Semua field wajib diisi!';
    }
}

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Universitas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root { --neo-black:#0a0a0a; --neo-yellow:#FFD60A; --neo-red:#FF2D20; --neo-blue:#0066FF; }
        body { font-family:'Space Mono',monospace; background:var(--neo-black); background-image:repeating-linear-gradient(0deg,transparent,transparent 28px,rgba(255,214,10,.05) 29px),repeating-linear-gradient(90deg,transparent,transparent 28px,rgba(255,214,10,.05) 29px); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .neo-card { border:3px solid var(--neo-black); box-shadow:8px 8px 0 var(--neo-yellow); }
        .neo-btn { border:3px solid var(--neo-black); box-shadow:4px 4px 0 var(--neo-black); font-family:'Space Mono'; font-weight:700; text-transform:uppercase; transition:all .1s; cursor:pointer; width:100%; }
        .neo-btn:hover { transform:translate(-2px,-2px); box-shadow:6px 6px 0 var(--neo-black); }
        .neo-input { border:3px solid var(--neo-black); font-family:'Space Mono'; background:white; outline:none; width:100%; padding:12px 14px; box-shadow:3px 3px 0 var(--neo-black); }
        .neo-input:focus { box-shadow:5px 5px 0 var(--neo-yellow); border-color:var(--neo-yellow); }
        .section-title { font-family:'Bebas Neue',sans-serif; letter-spacing:2px; }
    </style>
</head>
<body>
    <div style="width:100%;max-width:420px;padding:20px;">
        <div class="neo-card p-8" style="background:white;">
            <div class="text-center mb-8">
                <div style="background:var(--neo-black);display:inline-flex;width:60px;height:60px;align-items:center;justify-content:center;border:3px solid var(--neo-black);box-shadow:4px 4px 0 var(--neo-yellow);margin-bottom:16px;">
                    <span style="color:var(--neo-yellow);font-family:'Bebas Neue';font-size:1.8rem;">UN</span>
                </div>
                <h1 class="section-title text-3xl">ADMIN PORTAL</h1>
                <p style="font-size:0.7rem;color:gray;margin-top:4px;">UNIVERSITAS NUSANTARA — PMB SYSTEM</p>
            </div>

            <?php if ($error): ?>
            <div style="border:3px solid var(--neo-black);background:var(--neo-red);color:white;padding:12px;font-weight:bold;box-shadow:4px 4px 0 var(--neo-black);margin-bottom:16px;font-size:0.8rem;">
                ❌ <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="block text-xs font-bold mb-2 uppercase">Username</label>
                    <input type="text" name="username" class="neo-input" placeholder="admin" required autocomplete="username">
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold mb-2 uppercase">Password</label>
                    <input type="password" name="password" class="neo-input" placeholder="••••••••" required autocomplete="current-password">
                </div>
                <button type="submit" class="neo-btn py-4" style="background:var(--neo-black);color:var(--neo-yellow);">
                    🔐 MASUK KE DASHBOARD
                </button>
            </form>

            <div style="margin-top:20px;border:2px dashed #ccc;padding:12px;font-size:0.65rem;color:gray;text-align:center;">
                Demo: admin / password<br>
                (Password: <em>password</em> — ubah di produksi!)
            </div>

            <div class="text-center mt-4">
                <a href="../../index.php" style="font-size:0.7rem;color:gray;text-decoration:underline;">← Kembali ke halaman utama</a>
            </div>
        </div>
    </div>
</body>
</html>
