<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil — Universitas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root { --neo-black:#0a0a0a; --neo-yellow:#FFD60A; --neo-blue:#0066FF; --neo-red:#FF2D20; --neo-green:#00C853; }
        body { font-family:'Space Mono',monospace; background:#f5f0e8; background-image:radial-gradient(circle,#0a0a0a 1px,transparent 1px); background-size:28px 28px; }
        .neo-card { border:3px solid var(--neo-black); box-shadow:5px 5px 0 var(--neo-black); }
        .neo-btn { border:3px solid var(--neo-black); box-shadow:4px 4px 0 var(--neo-black); font-family:'Space Mono'; font-weight:700; text-transform:uppercase; transition:all .1s; cursor:pointer; }
        .neo-btn:hover { transform:translate(-2px,-2px); box-shadow:6px 6px 0 var(--neo-black); }
        .neo-input { border:3px solid var(--neo-black); font-family:'Space Mono'; background:white; outline:none; width:100%; padding:10px 14px; box-shadow:3px 3px 0 var(--neo-black); }
        .neo-input:focus { box-shadow:5px 5px 0 var(--neo-blue); border-color:var(--neo-blue); }
        .section-title { font-family:'Bebas Neue',sans-serif; letter-spacing:2px; }
        .tag { font-family:'Space Mono'; font-size:.7rem; font-weight:700; padding:2px 8px; border:2px solid var(--neo-black); display:inline-block; }
    </style>
</head>
<body>

<nav style="background:var(--neo-blue);border-bottom:4px solid var(--neo-black);" class="sticky top-0 z-50">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="../index.php" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:2px;color:white;">← UNIVERSITAS NUSANTARA</a>
        <div class="tag" style="background:var(--neo-yellow);">PENGUMUMAN HASIL</div>
    </div>
</nav>

<div class="max-w-5xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <div class="tag mb-3" style="background:var(--neo-red);color:white;">STEP 3</div>
        <h1 class="section-title text-5xl">PENGUMUMAN HASIL SELEKSI</h1>
        <p class="text-sm mt-2">Hasil seleksi berkas dokumen kandidat</p>
    </div>

    <!-- SEARCH -->
    <div class="neo-card p-6 mb-8" style="background:white;">
        <div class="flex gap-3">
            <input type="text" id="searchInput" class="neo-input" placeholder="Cari nama, nomor pendaftaran, atau email...">
            <button onclick="loadData(1)" class="neo-btn px-6 py-3 whitespace-nowrap" style="background:var(--neo-yellow);">CARI</button>
        </div>
    </div>

    <!-- STATS ROW -->
    <div class="grid grid-cols-3 gap-4 mb-8" id="statsRow">
        <div class="neo-card p-4 text-center" style="background:var(--neo-green);">
            <div style="font-family:'Bebas Neue';font-size:2.5rem;" id="stat_accepted">—</div>
            <div style="font-size:0.7rem;font-weight:700;">DITERIMA</div>
        </div>
        <div class="neo-card p-4 text-center" style="background:var(--neo-red);color:white;">
            <div style="font-family:'Bebas Neue';font-size:2.5rem;" id="stat_rejected">—</div>
            <div style="font-size:0.7rem;font-weight:700;">DITOLAK</div>
        </div>
        <div class="neo-card p-4 text-center" style="background:var(--neo-yellow);">
            <div style="font-family:'Bebas Neue';font-size:2.5rem;" id="stat_pending">—</div>
            <div style="font-size:0.7rem;font-weight:700;">MENUNGGU</div>
        </div>
    </div>

    <!-- RESULTS TABLE -->
    <div class="neo-card" style="background:white;" id="tableWrap">
        <div class="p-4 border-b-3" style="border-bottom:3px solid var(--neo-black);background:var(--neo-black);">
            <span style="color:var(--neo-yellow);font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:2px;">DAFTAR KANDIDAT</span>
        </div>
        <div id="tableBody" class="p-4">
            <div class="text-center py-8">⏳ Memuat data...</div>
        </div>
        <div id="paginationWrap" class="p-4 border-t-3" style="border-top:3px solid black;"></div>
    </div>
</div>

<script>
let currentPage = 1;

async function loadStats() {
    const resp = await fetch('../pages/api.php?action=stats');
    const d = await resp.json();
    document.getElementById('stat_accepted').textContent = d.accepted || 0;
    document.getElementById('stat_rejected').textContent = d.rejected || 0;
    document.getElementById('stat_pending').textContent = (d.pending || 0) + (d.document_review || 0);
}

async function loadData(page = 1) {
    currentPage = page;
    const q = encodeURIComponent(document.getElementById('searchInput').value);
    const resp = await fetch(`pengumuman_api.php?q=${q}&page=${page}`);
    const d = await resp.json();
    renderTable(d);
}

function renderTable(d) {
    const statusMap = {
        pending: ['⏳ Menunggu','#FFD60A','black'],
        document_review: ['🔍 Seleksi Berkas','#0066FF','white'],
        accepted: ['✅ DITERIMA','#00C853','black'],
        rejected: ['❌ Ditolak','#FF2D20','white'],
        enrolled: ['🎓 Terdaftar','#7B2FBE','white'],
        ospek_done: ['🎉 Ospek Selesai','#FF6B00','white'],
    };

    if (!d.data || d.data.length === 0) {
        document.getElementById('tableBody').innerHTML = '<div class="text-center py-10 text-gray-500">📭 Tidak ada data ditemukan</div>';
        document.getElementById('paginationWrap').innerHTML = '';
        return;
    }

    let html = '<div class="overflow-x-auto"><table class="w-full" style="border-collapse:collapse;">';
    html += '<thead><tr style="background:var(--neo-black);color:var(--neo-yellow);">';
    ['No. Daftar','Nama','Prodi','Status','Tgl Daftar'].forEach(h => {
        html += `<th style="padding:10px;font-family:Space Mono;font-size:0.7rem;text-align:left;border:2px solid #333;">${h}</th>`;
    });
    html += '</tr></thead><tbody>';

    d.data.forEach((r, i) => {
        const [label, bg, color] = statusMap[r.status] || ['?','#ccc','black'];
        const rowBg = i % 2 === 0 ? 'white' : '#fafafa';
        html += `<tr style="background:${rowBg};">
            <td style="padding:10px;font-size:0.75rem;border:2px solid #eee;font-weight:700;">${r.registration_number}</td>
            <td style="padding:10px;font-size:0.75rem;border:2px solid #eee;">${r.full_name}</td>
            <td style="padding:10px;font-size:0.7rem;border:2px solid #eee;">${r.faculty}<br><span style="color:gray;">${r.major}</span></td>
            <td style="padding:10px;border:2px solid #eee;">
                <span style="background:${bg};color:${color};border:2px solid black;padding:2px 8px;font-size:0.65rem;font-weight:700;display:inline-block;">${label}</span>
            </td>
            <td style="padding:10px;font-size:0.7rem;border:2px solid #eee;color:gray;">${r.created_at}</td>
        </tr>`;
    });
    html += '</tbody></table></div>';
    document.getElementById('tableBody').innerHTML = html;

    // Pagination
    const total = Math.ceil(d.total / d.per_page);
    let pgHtml = '<div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">';
    pgHtml += `<span style="font-size:0.7rem;color:gray;">${d.total} hasil</span>`;
    for (let i = 1; i <= total; i++) {
        const active = i === currentPage ? 'background:var(--neo-black);color:var(--neo-yellow);' : 'background:white;color:black;';
        pgHtml += `<button onclick="loadData(${i})" class="neo-btn px-3 py-1" style="${active}font-size:0.75rem;">${i}</button>`;
    }
    pgHtml += '</div>';
    document.getElementById('paginationWrap').innerHTML = pgHtml;
}

document.getElementById('searchInput').addEventListener('keydown', e => e.key === 'Enter' && loadData(1));
loadStats();
loadData(1);
</script>
</body>
</html>
