<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ospek — Universitas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root { --neo-black:#0a0a0a; --neo-yellow:#FFD60A; --neo-blue:#0066FF; --neo-red:#FF2D20; --neo-green:#00C853; --neo-orange:#FF6B00; }
        body { font-family:'Space Mono',monospace; background:#fff3e6; background-image:radial-gradient(circle,#0a0a0a 1px,transparent 1px); background-size:28px 28px; }
        .neo-card { border:3px solid var(--neo-black); box-shadow:5px 5px 0 var(--neo-black); background:white; }
        .neo-btn { border:3px solid var(--neo-black); box-shadow:4px 4px 0 var(--neo-black); font-family:'Space Mono'; font-weight:700; text-transform:uppercase; transition:all .1s; cursor:pointer; display:inline-block; }
        .neo-btn:hover { transform:translate(-2px,-2px); box-shadow:6px 6px 0 var(--neo-black); }
        .neo-btn:active { transform:translate(2px,2px); box-shadow:2px 2px 0 var(--neo-black); }
        .neo-input { border:3px solid var(--neo-black); font-family:'Space Mono'; background:white; outline:none; width:100%; padding:10px 14px; box-shadow:3px 3px 0 var(--neo-black); }
        .neo-input:focus { box-shadow:5px 5px 0 var(--neo-orange); border-color:var(--neo-orange); }
        .neo-select { border:3px solid var(--neo-black); font-family:'Space Mono'; background:white; width:100%; padding:10px 14px; box-shadow:3px 3px 0 var(--neo-black); appearance:none; }
        .section-title { font-family:'Bebas Neue',sans-serif; letter-spacing:2px; }
        .tag { font-family:'Space Mono'; font-size:.7rem; font-weight:700; padding:2px 8px; border:2px solid var(--neo-black); display:inline-block; }
        @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
        .bounce { animation:bounce 1s infinite; }
    </style>
</head>
<body>

<nav style="background:var(--neo-orange);border-bottom:4px solid var(--neo-black);" class="sticky top-0 z-50">
    <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="../index.php" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:2px;color:white;">← UNIVERSITAS NUSANTARA</a>
        <div class="tag" style="background:white;">ORIENTASI MAHASISWA BARU</div>
    </div>
</nav>

<!-- HERO -->
<section style="background:var(--neo-orange);border-bottom:4px solid var(--neo-black);" class="py-14">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <div class="bounce text-6xl mb-4">🎉</div>
        <div class="tag mb-3" style="background:white;">STEP 5 — FINAL</div>
        <h1 class="section-title text-6xl text-white" style="-webkit-text-stroke:2px var(--neo-black);">SELAMAT DATANG</h1>
        <h2 class="section-title text-4xl" style="color:var(--neo-yellow);">MAHASISWA BARU 2024/2025</h2>
        <p class="text-white text-sm mt-4">Program Orientasi Studi & Kehidupan Kampus</p>

        <div class="grid grid-cols-3 gap-4 mt-8 max-w-lg mx-auto">
            <?php $info=[['📅','5-7 Agt 2024','Pelaksanaan'],['🕗','07.00 WIB','Kumpul'],['📍','Aula Utama','Lokasi']];
            foreach($info as $i): ?>
            <div class="neo-card p-4 text-center">
                <div class="text-2xl"><?=$i[0]?></div>
                <div style="font-family:'Bebas Neue';font-size:1.1rem;line-height:1.2;"><?=$i[1]?></div>
                <div style="font-size:0.6rem;font-weight:700;color:gray;"><?=$i[2]?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="max-w-4xl mx-auto px-4 py-12">

    <!-- AGENDA -->
    <div class="neo-card p-6 mb-8">
        <div style="font-family:'Bebas Neue';font-size:1.8rem;margin-bottom:16px;border-bottom:3px solid black;padding-bottom:8px;">📋 AGENDA OSPEK</div>
        <?php
        $agenda = [
            ['Hari 1 — Sabtu, 5 Agt','Pembukaan & Perkenalan Universitas',['07.00 — Registrasi & Absensi','08.30 — Pembukaan oleh Rektor','10.00 — Pengenalan Fakultas','13.00 — Ishoma','14.00 — Ice Breaking & Perkenalan Teman'],'var(--neo-yellow)'],
            ['Hari 2 — Minggu, 6 Agt','Workshop & Pengenalan Kampus',['08.00 — City Tour Kampus','10.00 — Workshop Akademik','13.00 — Ishoma','14.00 — Pengenalan UKM & Organisasi','16.00 — Games & Team Building'],'white'],
            ['Hari 3 — Senin, 7 Agt','Penutupan & Wisuda Ospek',['08.00 — Sesi Motivasi','10.00 — Penampilan Seni Mahasiswa Baru','13.00 — Ishoma','14.00 — Upacara Penutupan','15.30 — Foto Bersama & Selesai'],'var(--neo-green)'],
        ];
        foreach($agenda as [$day, $theme, $items, $bg]): ?>
        <div class="mb-5 neo-card p-5" style="background:<?=$bg?>;">
            <div style="font-family:'Bebas Neue';font-size:1.2rem;"><?=$day?></div>
            <div style="font-size:0.75rem;font-weight:700;margin-bottom:10px;color:gray;"><?=$theme?></div>
            <?php foreach($items as $item): ?>
            <div style="font-size:0.75rem;padding:4px 0;border-bottom:1px dashed #999;">▶ <?=$item?></div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- PERLENGKAPAN -->
    <div class="neo-card p-6 mb-8" style="background:var(--neo-blue);color:white;">
        <div style="font-family:'Bebas Neue';font-size:1.8rem;margin-bottom:16px;">🎒 PERLENGKAPAN YANG DIBAWA</div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <?php $items=['Seragam Putih-Biru','Name Tag (disediakan)','Buku Tulis & Alat Tulis','Makan Siang Sendiri','Air Minum Tumbler','Masker Cadangan','Jas Almamater','KTP/Kartu Pelajar','Semangat 100%!'];
            foreach($items as $item): ?>
            <div style="border:2px solid white;padding:8px;font-size:0.7rem;background:rgba(255,255,255,0.1);">✓ <?=$item?></div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- REGISTRATION FORM -->
    <div class="neo-card p-6" id="regForm">
        <div style="font-family:'Bebas Neue';font-size:1.8rem;margin-bottom:4px;">📝 DAFTAR OSPEK</div>
        <p style="font-size:0.75rem;color:gray;margin-bottom:16px;">Khusus mahasiswa yang sudah melakukan daftar ulang (status: TERDAFTAR / ENROLLED)</p>

        <!-- Step 1: Verify -->
        <div class="mb-5">
            <label class="block text-xs font-bold mb-2 uppercase">Nomor Pendaftaran *</label>
            <div class="flex gap-3">
                <input type="text" id="ospekRegInput" class="neo-input" placeholder="REG-2024-XXXX">
                <button onclick="verifyForOspek()" class="neo-btn px-5 py-3 whitespace-nowrap" style="background:var(--neo-orange);color:white;">CARI</button>
            </div>
            <div id="ospekVerifyResult" class="mt-3"></div>
        </div>

        <div id="ospekFormFields" class="hidden">
            <form onsubmit="submitOspek(event)">
                <input type="hidden" id="ospekCandidateId" name="candidate_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Pilih Batch *</label>
                        <select name="ospek_batch" class="neo-select" required>
                            <option value="">-- Pilih Batch --</option>
                            <option value="Batch A (Teknik & Sains)">Batch A — Teknik & Sains</option>
                            <option value="Batch B (Ekonomi & Hukum)">Batch B — Ekonomi & Hukum</option>
                            <option value="Batch C (Kedokteran & Kesehatan)">Batch C — Kedokteran & Kesehatan</option>
                            <option value="Batch D (FISIP & Pendidikan)">Batch D — FISIP & Pendidikan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Nomor Grup</label>
                        <input type="number" name="group_number" class="neo-input" placeholder="1-20" min="1" max="20">
                    </div>
                </div>
                <div class="text-center mt-6">
                    <button type="submit" class="neo-btn px-10 py-4 text-base" style="background:var(--neo-orange);color:white;">
                        🎉 DAFTAR OSPEK SEKARANG
                    </button>
                </div>
                <div id="ospekMsg" class="mt-4"></div>
            </form>
        </div>
    </div>
</div>

<script>
async function verifyForOspek() {
    const q = document.getElementById('ospekRegInput').value.trim();
    if (!q) return;
    const result = document.getElementById('ospekVerifyResult');
    result.innerHTML = '<div>⏳ Mencari data...</div>';

    const resp = await fetch('../pages/api.php?action=cek_status&q=' + encodeURIComponent(q));
    const d = await resp.json();

    if (!d.found) {
        result.innerHTML = '<div style="border:3px solid black;background:#FF2D20;color:white;padding:10px;font-weight:bold;box-shadow:4px 4px 0 black;">❌ Nomor tidak ditemukan</div>';
        document.getElementById('ospekFormFields').classList.add('hidden');
        return;
    }

    if (!['enrolled','accepted'].includes(d.status)) {
        result.innerHTML = `<div style="border:3px solid black;background:#FFD60A;padding:10px;font-weight:bold;box-shadow:4px 4px 0 black;">
            ⚠️ Belum bisa mendaftar ospek. Selesaikan daftar ulang terlebih dahulu.<br>
            <span style="font-size:0.7rem;">Status saat ini: ${d.status}</span>
        </div>`;
        document.getElementById('ospekFormFields').classList.add('hidden');
        return;
    }

    document.getElementById('ospekCandidateId').value = d.id;
    result.innerHTML = `<div style="border:3px solid black;background:#00C853;padding:12px;box-shadow:5px 5px 0 black;">
        <strong>✅ ${d.full_name}</strong> — ${d.faculty} / ${d.major}<br>
        <span style="font-size:0.7rem;">${d.registration_number}</span>
    </div>`;
    document.getElementById('ospekFormFields').classList.remove('hidden');
}

async function submitOspek(e) {
    e.preventDefault();
    const form = e.target;
    const data = new FormData(form);
    const msg = document.getElementById('ospekMsg');
    msg.innerHTML = '<div>⏳ Mendaftarkan...</div>';

    const resp = await fetch('../pages/ospek_handler.php', { method:'POST', body: data });
    const d = await resp.json();

    if (d.success) {
        msg.innerHTML = `<div style="border:3px solid black;background:#00C853;padding:16px;box-shadow:5px 5px 0 black;font-weight:bold;">
            🎉 BERHASIL TERDAFTAR OSPEK!<br>
            <span style="font-size:0.75rem;">Nomor Grup: ${d.group_number || '-'} | Batch: ${d.batch}<br>Sampai jumpa di hari H! 🎓</span>
        </div>`;
        form.reset();
        document.getElementById('ospekFormFields').classList.add('hidden');
        document.getElementById('ospekVerifyResult').innerHTML = '';
        document.getElementById('ospekRegInput').value = '';
    } else {
        msg.innerHTML = `<div style="border:3px solid black;background:#FF2D20;color:white;padding:12px;font-weight:bold;box-shadow:4px 4px 0 black;">❌ ${d.error || 'Gagal mendaftar.'}</div>`;
    }
}
</script>
</body>
</html>
