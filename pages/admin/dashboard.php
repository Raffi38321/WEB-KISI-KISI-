<?php
require_once __DIR__ . '/../../config/db.php';

// Auth check
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$db  = getDB();
$tab = $_GET['tab'] ?? 'dashboard';
$msg = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $id     = (int)$_POST['candidate_id'];
        $status = $_POST['status'];
        $allowed = ['pending','document_review','accepted','rejected','enrolled','ospek_done'];
        if (in_array($status, $allowed)) {
            $db->prepare("UPDATE candidates SET status=? WHERE id=?")->execute([$status, $id]);
            $msg = '✅ Status berhasil diupdate!';
        }
    }

    if ($action === 'verify_payment') {
        $pay_id = (int)$_POST['payment_id'];
        $cand_id = (int)$_POST['candidate_id'];
        $db->prepare("UPDATE payments SET status='verified', verified_at=NOW() WHERE id=?")->execute([$pay_id]);
        $db->prepare("UPDATE candidates SET status='enrolled' WHERE id=?")->execute([$cand_id]);
        $msg = '✅ Pembayaran diverifikasi! Status kandidat → TERDAFTAR';
    }

    if ($action === 'reject_payment') {
        $pay_id = (int)$_POST['payment_id'];
        $db->prepare("UPDATE payments SET status='failed' WHERE id=?")->execute([$pay_id]);
        $msg = '❌ Pembayaran ditolak.';
    }

    if ($action === 'update_doc') {
        $doc_id  = (int)$_POST['doc_id'];
        $dstatus = $_POST['doc_status'];
        $notes   = trim($_POST['notes'] ?? '');
        $db->prepare("UPDATE documents SET status=?, notes=?, reviewed_at=NOW() WHERE id=?")->execute([$dstatus, $notes, $doc_id]);
        $msg = '✅ Status dokumen diupdate!';
    }
}

// FETCH DATA BY TAB
$stats = [];
foreach (['pending','document_review','accepted','rejected','enrolled','ospek_done'] as $s) {
    $st = $db->prepare("SELECT COUNT(*) FROM candidates WHERE status=?");
    $st->execute([$s]);
    $stats[$s] = (int)$st->fetchColumn();
}
$stats['total'] = array_sum($stats);

$candidates = []; $payments = []; $ospeks = [];

if ($tab === 'candidates' || $tab === 'dashboard') {
    $filter = $_GET['filter'] ?? '';
    $q      = $_GET['q'] ?? '';
    $page   = max(1, (int)($_GET['page'] ?? 1));
    $limit  = 20;
    $offset = ($page - 1) * $limit;
    $where  = '1=1';
    $params = [];
    if ($filter) { $where .= ' AND status=?'; $params[] = $filter; }
    if ($q) { $where .= ' AND (full_name LIKE ? OR registration_number LIKE ? OR email LIKE ?)'; $like="%$q%"; $params=array_merge($params,[$like,$like,$like]); }
    $cnt = $db->prepare("SELECT COUNT(*) FROM candidates WHERE $where");
    $cnt->execute($params);
    $total_cands = (int)$cnt->fetchColumn();
    $stmt = $db->prepare("SELECT * FROM candidates WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    $stmt->execute($params);
    $candidates = $stmt->fetchAll();
}

if ($tab === 'payments') {
    $stmt = $db->query("SELECT p.*, c.full_name, c.registration_number, c.faculty FROM payments p JOIN candidates c ON p.candidate_id=c.id ORDER BY p.paid_at DESC LIMIT 50");
    $payments = $stmt->fetchAll();
}

if ($tab === 'ospek') {
    $stmt = $db->query("SELECT o.*, c.full_name, c.registration_number, c.faculty, c.major FROM ospek o JOIN candidates c ON o.candidate_id=c.id ORDER BY o.registered_at DESC");
    $ospeks = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Universitas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root { --neo-black:#0a0a0a; --neo-yellow:#FFD60A; --neo-blue:#0066FF; --neo-red:#FF2D20; --neo-green:#00C853; --neo-orange:#FF6B00; --neo-purple:#7B2FBE; }
        * { box-sizing:border-box; }
        body { font-family:'Space Mono',monospace; background:#f0f0f0; margin:0; }
        .neo-card { border:3px solid var(--neo-black); box-shadow:5px 5px 0 var(--neo-black); background:white; }
        .neo-btn { border:3px solid var(--neo-black); box-shadow:3px 3px 0 var(--neo-black); font-family:'Space Mono'; font-weight:700; text-transform:uppercase; transition:all .1s; cursor:pointer; display:inline-block; padding:6px 14px; font-size:0.7rem; }
        .neo-btn:hover { transform:translate(-1px,-1px); box-shadow:4px 4px 0 var(--neo-black); }
        .neo-btn:active { transform:translate(1px,1px); box-shadow:1px 1px 0 var(--neo-black); }
        .neo-input { border:2px solid var(--neo-black); font-family:'Space Mono'; background:white; outline:none; padding:8px 10px; font-size:0.8rem; }
        .neo-input:focus { box-shadow:3px 3px 0 var(--neo-blue); }
        .sidebar { width:220px; min-height:100vh; background:var(--neo-black); border-right:4px solid var(--neo-black); position:fixed; top:0; left:0; z-index:100; }
        .main { margin-left:220px; min-height:100vh; }
        .nav-item { display:block; padding:12px 20px; font-size:0.75rem; font-weight:700; letter-spacing:1px; color:#aaa; text-decoration:none; transition:all .1s; border-left:4px solid transparent; }
        .nav-item:hover, .nav-item.active { color:var(--neo-yellow); background:rgba(255,214,10,.1); border-left-color:var(--neo-yellow); }
        .section-title { font-family:'Bebas Neue',sans-serif; letter-spacing:2px; }
        .badge { font-size:0.65rem; font-weight:700; padding:2px 6px; border:2px solid black; display:inline-block; }
        table { width:100%; border-collapse:collapse; }
        th { background:var(--neo-black); color:var(--neo-yellow); font-size:0.65rem; padding:8px; text-align:left; border:1px solid #333; }
        td { font-size:0.72rem; padding:8px; border:1px solid #ddd; vertical-align:middle; }
        tr:nth-child(even) td { background:#fafafa; }
        tr:hover td { background:#fffde7; }
        .modal { display:none; position:fixed; inset:0; background:rgba(0,0,0,.8); z-index:1000; align-items:center; justify-content:center; }
        .modal.active { display:flex; }
        .modal-box { background:white; border:4px solid var(--neo-black); box-shadow:12px 12px 0 var(--neo-black); max-width:580px; width:95%; max-height:90vh; overflow-y:auto; }
        select.neo-input { appearance:none; }
        .tag { font-size:0.65rem; font-weight:700; padding:2px 8px; border:2px solid black; display:inline-block; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div style="padding:20px;border-bottom:3px solid #333;">
        <div style="font-family:'Bebas Neue';font-size:1.4rem;color:var(--neo-yellow);letter-spacing:2px;">ADMIN PANEL</div>
        <div style="font-size:0.6rem;color:#666;">Universitas Nusantara</div>
        <div style="font-size:0.65rem;color:#aaa;margin-top:6px;">👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></div>
        <div style="font-size:0.6rem;color:var(--neo-orange);"><?= strtoupper($_SESSION['admin_role']) ?></div>
    </div>

    <?php
    $navItems = [
        ['dashboard','📊','Dashboard',''],
        ['candidates','👥','Kandidat',''],
        ['payments','💳','Pembayaran',''],
        ['ospek','🎉','Data Ospek',''],
    ];
    foreach ($navItems as [$key,$icon,$label,$badge]):
        $active = $tab === $key ? 'active' : '';
    ?>
    <a href="?tab=<?=$key?>" class="nav-item <?=$active?>"><?=$icon?> <?=$label?></a>
    <?php endforeach; ?>

    <div style="position:absolute;bottom:0;left:0;right:0;padding:16px;border-top:2px solid #333;">
        <a href="logout.php" class="neo-btn" style="background:var(--neo-red);color:white;width:100%;text-align:center;">🚪 LOGOUT</a>
        <a href="../../index.php" style="display:block;text-align:center;color:#666;font-size:0.65rem;margin-top:8px;">← Halaman Publik</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- TOP BAR -->
    <div style="background:var(--neo-yellow);border-bottom:3px solid var(--neo-black);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;">
        <h1 class="section-title text-2xl"><?= strtoupper($tab) ?></h1>
        <div style="font-size:0.7rem;"><?= date('l, d F Y') ?></div>
    </div>

    <?php if ($msg): ?>
    <div style="margin:16px 24px;border:3px solid black;background:<?= strpos($msg,'✅')!==false?'#00C853':'#FF2D20' ?>;<?= strpos($msg,'✅')!==false?'':'color:white;' ?>padding:12px;font-weight:bold;box-shadow:4px 4px 0 black;font-size:0.8rem;">
        <?= $msg ?>
    </div>
    <?php endif; ?>

    <div style="padding:24px;">

    <!-- ===== DASHBOARD TAB ===== -->
    <?php if ($tab === 'dashboard'): ?>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <?php
        $sCards = [
            ['total','TOTAL','#f5f0e8','black'],
            ['pending','MENUNGGU','var(--neo-yellow)','black'],
            ['document_review','SELEKSI','#93c5fd','black'],
            ['accepted','DITERIMA','var(--neo-green)','black'],
            ['rejected','DITOLAK','var(--neo-red)','white'],
            ['enrolled','TERDAFTAR','var(--neo-purple)','white'],
        ];
        foreach($sCards as [$key,$label,$bg,$color]): ?>
        <div class="neo-card p-4 text-center" style="background:<?=$bg?>;color:<?=$color?>;">
            <div style="font-family:'Bebas Neue';font-size:2.5rem;line-height:1;"><?=$stats[$key]?></div>
            <div style="font-size:0.6rem;font-weight:700;"><?=$label?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent Candidates -->
    <div class="neo-card">
        <div style="padding:12px 16px;border-bottom:3px solid black;display:flex;justify-content:space-between;align-items:center;background:var(--neo-black);">
            <span style="color:var(--neo-yellow);font-family:'Bebas Neue';font-size:1.1rem;">PENDAFTAR TERBARU</span>
            <a href="?tab=candidates" class="neo-btn" style="background:var(--neo-yellow);">Lihat Semua</a>
        </div>
        <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>No. Daftar</th><th>Nama</th><th>Fakultas</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach(array_slice($candidates,0,10) as $c):
                $badge = getStatusBadge($c['status']); ?>
            <tr>
                <td><strong><?=htmlspecialchars($c['registration_number'])?></strong></td>
                <td><?=htmlspecialchars($c['full_name'])?></td>
                <td style="font-size:0.65rem;"><?=htmlspecialchars($c['faculty'])?><br><span style="color:gray;"><?=htmlspecialchars($c['major'])?></span></td>
                <td><span class="badge" style="background:<?= explode(' ',$badge['color'])[1]??'#eee' ?>;"><?=$badge['label']?></span></td>
                <td style="color:gray;font-size:0.65rem;"><?=date('d M Y', strtotime($c['created_at']))?></td>
                <td>
                    <button onclick="openEditModal(<?=htmlspecialchars(json_encode($c))?> )" class="neo-btn" style="background:var(--neo-blue);color:white;">EDIT</button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- ===== CANDIDATES TAB ===== -->
    <?php elseif ($tab === 'candidates'): ?>
    <form method="GET" class="flex gap-3 mb-6 flex-wrap">
        <input type="hidden" name="tab" value="candidates">
        <input type="text" name="q" value="<?=htmlspecialchars($_GET['q']??'')?>" class="neo-input" placeholder="Cari nama / no daftar / email" style="flex:1;min-width:200px;">
        <select name="filter" class="neo-input" style="width:auto;">
            <option value="">Semua Status</option>
            <?php foreach(['pending','document_review','accepted','rejected','enrolled','ospek_done'] as $s): ?>
            <option value="<?=$s?>" <?= ($_GET['filter']??'')===$s?'selected':'' ?>><?=ucfirst(str_replace('_',' ',$s))?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="neo-btn" style="background:var(--neo-black);color:var(--neo-yellow);">CARI</button>
    </form>

    <div class="neo-card">
        <div style="padding:12px 16px;border-bottom:3px solid black;background:var(--neo-black);">
            <span style="color:var(--neo-yellow);font-family:'Bebas Neue';font-size:1.1rem;">
                SEMUA KANDIDAT — <?=$total_cands?> DATA
            </span>
        </div>
        <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>No. Daftar</th><th>Nama</th><th>Email</th><th>Fakultas/Prodi</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach($candidates as $c):
                $badge = getStatusBadge($c['status']); ?>
            <tr>
                <td><strong><?=htmlspecialchars($c['registration_number'])?></strong></td>
                <td><?=htmlspecialchars($c['full_name'])?></td>
                <td style="font-size:0.65rem;color:#555;"><?=htmlspecialchars($c['email'])?><br><?=htmlspecialchars($c['phone'])?></td>
                <td style="font-size:0.65rem;"><?=htmlspecialchars($c['faculty'])?><br><span style="color:gray;"><?=htmlspecialchars($c['major'])?></span></td>
                <td>
                    <span class="badge" style="background:<?=explode(' ',$badge['color'])[1]??'#eee'?>;"><?=$badge['label']?></span>
                </td>
                <td style="color:gray;font-size:0.65rem;"><?=date('d M Y', strtotime($c['created_at']))?></td>
                <td>
                    <button onclick="openEditModal(<?=htmlspecialchars(json_encode($c))?> )" class="neo-btn" style="background:var(--neo-blue);color:white;">EDIT</button>
                    <button onclick="openDocsModal(<?=$c['id']?>, '<?=htmlspecialchars($c['full_name'])?>')" class="neo-btn mt-1" style="background:var(--neo-orange);color:white;">DOKUMEN</button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <!-- Pagination -->
        <?php
        $total_pages = ceil($total_cands / 20);
        if ($total_pages > 1): ?>
        <div style="padding:12px 16px;border-top:2px solid #eee;display:flex;gap:6px;flex-wrap:wrap;">
            <?php for($i=1;$i<=$total_pages;$i++):
                $active = $i===$page?'background:var(--neo-black);color:var(--neo-yellow);':'background:white;color:black;'; ?>
            <a href="?tab=candidates&page=<?=$i?>&q=<?=urlencode($_GET['q']??'')?>&filter=<?=urlencode($_GET['filter']??'')?>" 
               class="neo-btn" style="<?=$active?>"><?=$i?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- ===== PAYMENTS TAB ===== -->
    <?php elseif ($tab === 'payments'): ?>
    <div class="neo-card">
        <div style="padding:12px 16px;border-bottom:3px solid black;background:var(--neo-black);">
            <span style="color:var(--neo-yellow);font-family:'Bebas Neue';font-size:1.1rem;">MANAJEMEN PEMBAYARAN</span>
        </div>
        <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Kandidat</th><th>Nominal</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Tgl Bayar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach($payments as $p):
                $pColor = match($p['status']){
                    'verified'=>'#00C853','failed'=>'#FF2D20',default=>'#FFD60A'
                }; ?>
            <tr>
                <td><strong><?=htmlspecialchars($p['full_name'])?></strong><br><span style="color:gray;font-size:0.65rem;"><?=htmlspecialchars($p['registration_number'])?></span></td>
                <td style="font-weight:700;"><?=formatRupiah((float)$p['amount'])?></td>
                <td style="text-transform:uppercase;"><?=htmlspecialchars($p['payment_method'])?></td>
                <td><?php if($p['payment_proof']): ?>
                    <a href="../../<?=htmlspecialchars($p['payment_proof'])?>" target="_blank" class="neo-btn" style="background:var(--neo-blue);color:white;">LIHAT</a>
                <?php else: ?><span style="color:gray;">-</span><?php endif; ?></td>
                <td>
                    <span class="badge" style="background:<?=$pColor?>;<?=$p['status']==='failed'?'color:white;':''?>">
                        <?=strtoupper($p['status'])?>
                    </span>
                </td>
                <td style="font-size:0.65rem;color:gray;"><?=date('d M Y H:i',strtotime($p['paid_at']))?></td>
                <td>
                    <?php if($p['status']==='pending'): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="verify_payment">
                        <input type="hidden" name="payment_id" value="<?=$p['id']?>">
                        <input type="hidden" name="candidate_id" value="<?=$p['candidate_id']?>">
                        <button type="submit" class="neo-btn" style="background:var(--neo-green);">✓ VERIF</button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="reject_payment">
                        <input type="hidden" name="payment_id" value="<?=$p['id']?>">
                        <button type="submit" class="neo-btn" style="background:var(--neo-red);color:white;">✗ TOLAK</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($payments)): ?>
            <tr><td colspan="7" style="text-align:center;color:gray;padding:24px;">Belum ada data pembayaran</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- ===== OSPEK TAB ===== -->
    <?php elseif ($tab === 'ospek'): ?>
    <div class="neo-card">
        <div style="padding:12px 16px;border-bottom:3px solid black;background:var(--neo-orange);">
            <span style="color:white;font-family:'Bebas Neue';font-size:1.1rem;">DATA PESERTA OSPEK — <?=count($ospeks)?> TERDAFTAR</span>
        </div>
        <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>No. Daftar</th><th>Nama</th><th>Fakultas</th><th>Batch</th><th>Grup</th><th>Kehadiran</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach($ospeks as $o):
                $attColor = match($o['attendance']){
                    'attended'=>'#00C853','absent'=>'#FF2D20',default=>'#FFD60A'
                }; ?>
            <tr>
                <td><strong><?=htmlspecialchars($o['registration_number'])?></strong></td>
                <td><?=htmlspecialchars($o['full_name'])?></td>
                <td style="font-size:0.65rem;"><?=htmlspecialchars($o['faculty'])?><br><span style="color:gray;"><?=htmlspecialchars($o['major'])?></span></td>
                <td style="font-size:0.65rem;"><?=htmlspecialchars($o['ospek_batch'])?></td>
                <td style="text-align:center;font-weight:700;"><?=$o['group_number']??'—'?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="update_ospek_attendance">
                        <input type="hidden" name="ospek_id" value="<?=$o['id']?>">
                        <select name="attendance" class="neo-input" style="font-size:0.65rem;padding:4px 6px;" onchange="this.form.submit()">
                            <option value="registered" <?=$o['attendance']==='registered'?'selected':''?>>📋 Terdaftar</option>
                            <option value="attended" <?=$o['attendance']==='attended'?'selected':''?>>✅ Hadir</option>
                            <option value="absent" <?=$o['attendance']==='absent'?'selected':''?>>❌ Absen</option>
                        </select>
                    </form>
                </td>
                <td style="font-size:0.65rem;color:gray;"><?=date('d M Y',strtotime($o['registered_at']))?></td>
                <td style="font-size:0.65rem;">
                    <span class="badge" style="background:<?=$attColor?>;"><?=strtoupper($o['attendance'])?></span>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($ospeks)): ?>
            <tr><td colspan="8" style="text-align:center;color:gray;padding:24px;">Belum ada peserta ospek terdaftar</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
    <?php endif; ?>

    </div><!-- /padding -->
</div><!-- /main -->

<!-- EDIT STATUS MODAL -->
<div id="editModal" class="modal">
    <div class="modal-box">
        <div style="padding:16px 20px;border-bottom:3px solid black;background:var(--neo-blue);display:flex;justify-content:space-between;align-items:center;">
            <span style="color:white;font-family:'Bebas Neue';font-size:1.2rem;">EDIT KANDIDAT</span>
            <button onclick="closeModal('editModal')" style="color:white;font-size:1.5rem;background:none;border:none;cursor:pointer;">✕</button>
        </div>
        <div style="padding:20px;">
            <div id="editCandidateInfo" style="margin-bottom:16px;padding:12px;background:#f5f5f5;border:2px solid #ccc;font-size:0.75rem;"></div>
            <form method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="candidate_id" id="editCandidateId">
                <label style="display:block;font-size:0.75rem;font-weight:700;margin-bottom:8px;">STATUS BARU</label>
                <select name="status" id="editStatus" class="neo-input" style="width:100%;margin-bottom:16px;">
                    <?php foreach(['pending','document_review','accepted','rejected','enrolled','ospek_done'] as $s): ?>
                    <option value="<?=$s?>"><?=ucfirst(str_replace('_',' ',$s))?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="neo-btn" style="background:var(--neo-black);color:var(--neo-yellow);width:100%;padding:12px;font-size:0.9rem;">
                    💾 SIMPAN PERUBAHAN
                </button>
            </form>
        </div>
    </div>
</div>

<!-- DOCS MODAL -->
<div id="docsModal" class="modal">
    <div class="modal-box" style="max-width:640px;">
        <div style="padding:16px 20px;border-bottom:3px solid black;background:var(--neo-orange);display:flex;justify-content:space-between;align-items:center;">
            <span id="docsModalTitle" style="color:white;font-family:'Bebas Neue';font-size:1.2rem;">DOKUMEN KANDIDAT</span>
            <button onclick="closeModal('docsModal')" style="color:white;font-size:1.5rem;background:none;border:none;cursor:pointer;">✕</button>
        </div>
        <div id="docsContent" style="padding:20px;">
            <div style="text-align:center;color:gray;">⏳ Memuat dokumen...</div>
        </div>
    </div>
</div>

<script>
function openEditModal(c) {
    document.getElementById('editCandidateId').value = c.id;
    document.getElementById('editStatus').value = c.status;
    document.getElementById('editCandidateInfo').innerHTML = 
        `<strong>${c.full_name}</strong> — ${c.registration_number}<br>
         <span style="color:gray;">${c.faculty} / ${c.major}<br>${c.email}</span>`;
    document.getElementById('editModal').classList.add('active');
}

async function openDocsModal(id, name) {
    document.getElementById('docsModalTitle').textContent = 'DOKUMEN: ' + name;
    document.getElementById('docsContent').innerHTML = '<div style="text-align:center;color:gray;">⏳ Memuat...</div>';
    document.getElementById('docsModal').classList.add('active');

    const resp = await fetch('docs_api.php?candidate_id=' + id);
    const docs = await resp.json();

    const typeLabel = {ktp:'KTP',ijazah:'Ijazah',raport:'Raport',pas_foto:'Pas Foto',surat_keterangan:'Surat Ket.',cv:'CV'};
    if (!docs.length) {
        document.getElementById('docsContent').innerHTML = '<div style="text-align:center;color:gray;padding:24px;">Belum ada dokumen diunggah</div>';
        return;
    }
    let html = '';
    docs.forEach(d => {
        const statusColor = {pending:'#FFD60A',approved:'#00C853',rejected:'#FF2D20'}[d.status]||'#eee';
        const isImg = /\.(jpg|jpeg|png)$/i.test(d.file_path);
        html += `<div style="border:3px solid black;margin-bottom:12px;box-shadow:4px 4px 0 black;">
            <div style="background:var(--neo-black);color:var(--neo-yellow);padding:8px 12px;display:flex;justify-content:space-between;align-items:center;">
                <span style="font-family:'Bebas Neue';font-size:1rem;">${typeLabel[d.doc_type]||d.doc_type}</span>
                <span style="background:${statusColor};border:2px solid white;padding:2px 8px;font-size:0.65rem;font-weight:700;">${d.status.toUpperCase()}</span>
            </div>
            ${isImg ? `<img src="../../${d.file_path}" style="width:100%;max-height:160px;object-fit:cover;border-bottom:2px solid #eee;">` : ''}
            <div style="padding:12px;">
                ${d.notes ? `<div style="font-size:0.7rem;color:gray;margin-bottom:8px;">Catatan: ${d.notes}</div>` : ''}
                <form method="POST" style="display:flex;gap:6px;flex-wrap:wrap;">
                    <input type="hidden" name="action" value="update_doc">
                    <input type="hidden" name="doc_id" value="${d.id}">
                    <select name="doc_status" class="neo-input" style="font-size:0.7rem;padding:4px 8px;">
                        <option value="pending" ${d.status==='pending'?'selected':''}>Pending</option>
                        <option value="approved" ${d.status==='approved'?'selected':''}>Approved</option>
                        <option value="rejected" ${d.status==='rejected'?'selected':''}>Rejected</option>
                    </select>
                    <input type="text" name="notes" class="neo-input" style="flex:1;font-size:0.7rem;padding:4px 8px;" placeholder="Catatan..." value="${d.notes||''}">
                    <button type="submit" class="neo-btn" style="background:var(--neo-green);font-size:0.65rem;">SIMPAN</button>
                </form>
            </div>
        </div>`;
    });
    document.getElementById('docsContent').innerHTML = html;
}

function closeModal(id) { document.getElementById(id).classList.remove('active'); }
document.querySelectorAll('.modal').forEach(m => m.addEventListener('click', e => { if(e.target===m) closeModal(m.id); }));
</script>
</body>
</html>
