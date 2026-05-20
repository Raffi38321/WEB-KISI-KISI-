<?php require_once __DIR__ . '/../config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang & Pembayaran — Universitas Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        :root { --neo-black:#0a0a0a; --neo-yellow:#FFD60A; --neo-blue:#0066FF; --neo-red:#FF2D20; --neo-green:#00C853; --neo-orange:#FF6B00; }
        body { font-family:'Space Mono',monospace; background:#f5f0e8; background-image:radial-gradient(circle,#0a0a0a 1px,transparent 1px); background-size:28px 28px; }
        .neo-card { border:3px solid var(--neo-black); box-shadow:5px 5px 0 var(--neo-black); background:white; }
        .neo-btn { border:3px solid var(--neo-black); box-shadow:4px 4px 0 var(--neo-black); font-family:'Space Mono'; font-weight:700; text-transform:uppercase; transition:all .1s; cursor:pointer; display:inline-block; }
        .neo-btn:hover { transform:translate(-2px,-2px); box-shadow:6px 6px 0 var(--neo-black); }
        .neo-btn:active { transform:translate(2px,2px); box-shadow:2px 2px 0 var(--neo-black); }
        .neo-input { border:3px solid var(--neo-black); font-family:'Space Mono'; background:white; outline:none; width:100%; padding:10px 14px; box-shadow:3px 3px 0 var(--neo-black); }
        .neo-input:focus { box-shadow:5px 5px 0 var(--neo-blue); border-color:var(--neo-blue); }
        .neo-select { border:3px solid var(--neo-black); font-family:'Space Mono'; background:white; width:100%; padding:10px 14px; box-shadow:3px 3px 0 var(--neo-black); appearance:none; }
        .section-title { font-family:'Bebas Neue',sans-serif; letter-spacing:2px; }
        .tag { font-family:'Space Mono'; font-size:.7rem; font-weight:700; padding:2px 8px; border:2px solid var(--neo-black); display:inline-block; }
        .step-line { height:4px; background:var(--neo-black); flex:1; }
    </style>
</head>
<body>

<nav style="background:var(--neo-green);border-bottom:4px solid var(--neo-black);" class="sticky top-0 z-50">
    <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="../index.php" style="font-family:'Bebas Neue';font-size:1.2rem;letter-spacing:2px;color:var(--neo-black);">← UNIVERSITAS NUSANTARA</a>
        <div class="tag" style="background:white;">DAFTAR ULANG & BAYAR</div>
    </div>
</nav>

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <div class="tag mb-3" style="background:var(--neo-orange);color:white;">STEP 4</div>
        <h1 class="section-title text-5xl">DAFTAR ULANG & PEMBAYARAN</h1>
        <p class="text-sm mt-2">Khusus untuk kandidat yang telah DITERIMA</p>
    </div>

    <!-- Info Banner -->
    <div class="neo-card p-5 mb-8" style="background:var(--neo-yellow);">
        <div style="font-family:'Bebas Neue';font-size:1.3rem;">⚠️ PERHATIAN PENTING</div>
        <ul class="text-sm mt-2 list-disc ml-5 space-y-1">
            <li>Hanya kandidat dengan status <strong>DITERIMA</strong> yang bisa melakukan daftar ulang</li>
            <li>Batas waktu daftar ulang: <strong>30 April 2024</strong></li>
            <li>Kandidat yang tidak daftar ulang dianggap mengundurkan diri</li>
            <li>Upload bukti pembayaran SPP setelah transfer</li>
        </ul>
    </div>

    <!-- Step 1: Verify -->
    <div class="neo-card p-6 mb-6">
        <div style="font-family:'Bebas Neue';font-size:1.5rem;margin-bottom:16px;">
            <span class="tag mr-2" style="background:var(--neo-black);color:var(--neo-yellow);">01</span>
            VERIFIKASI NOMOR PENDAFTARAN
        </div>
        <div class="flex gap-3">
            <input type="text" id="regInput" class="neo-input" placeholder="Masukkan nomor pendaftaran (contoh: REG-2024-0001)">
            <button onclick="verifyCandidate()" class="neo-btn px-6 py-3 whitespace-nowrap" style="background:var(--neo-black);color:var(--neo-yellow);">VERIFIKASI</button>
        </div>
        <div id="verifyResult" class="mt-4"></div>
    </div>

    <!-- Step 2: Payment Form (hidden until verified) -->
    <div id="paymentSection" class="hidden">
        <!-- Fee Info -->
        <div class="neo-card p-6 mb-6">
            <div style="font-family:'Bebas Neue';font-size:1.5rem;margin-bottom:16px;">
                <span class="tag mr-2" style="background:var(--neo-green);">02</span>
                INFORMASI BIAYA
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4" id="feeInfo">
                <!-- filled by JS -->
            </div>
            <!-- Bank Account Info -->
            <div class="neo-card p-4" style="background:#f5f5f5;border-color:#aaa;">
                <div style="font-family:'Bebas Neue';font-size:1rem;margin-bottom:8px;">🏦 REKENING PEMBAYARAN</div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <?php
                    $banks = [
                        ['BCA','1234567890','UNIV NUSANTARA'],
                        ['Mandiri','0987654321','UNIV NUSANTARA'],
                        ['BNI','1122334455','UNIV NUSANTARA'],
                    ];
                    foreach($banks as $b): ?>
                    <div style="border:2px solid black;padding:12px;background:white;">
                        <div style="font-weight:700;font-size:0.75rem;"><?=$b[0]?></div>
                        <div style="font-family:'Bebas Neue';font-size:1.2rem;"><?=$b[1]?></div>
                        <div style="font-size:0.65rem;color:gray;">a.n. <?=$b[2]?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Upload Payment Proof -->
        <div class="neo-card p-6 mb-6">
            <div style="font-family:'Bebas Neue';font-size:1.5rem;margin-bottom:16px;">
                <span class="tag mr-2" style="background:var(--neo-blue);color:white;">03</span>
                UPLOAD BUKTI PEMBAYARAN
            </div>
            <form id="paymentForm" onsubmit="submitPayment(event)" enctype="multipart/form-data">
                <input type="hidden" id="candidateIdHidden" name="candidate_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Metode Pembayaran *</label>
                        <select name="payment_method" class="neo-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="virtual_account">Virtual Account</option>
                            <option value="cash">Cash (Datang Langsung)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Jumlah Bayar *</label>
                        <input type="number" name="amount" class="neo-input" placeholder="Nominal dalam Rupiah" required min="1">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold mb-2 uppercase">Bukti Pembayaran (Foto/PDF) *</label>
                        <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="neo-input py-2" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold mb-2 uppercase">Catatan (Opsional)</label>
                        <textarea name="notes" class="neo-input" rows="2" placeholder="Contoh: Transfer dari BCA tanggal 15 April pukul 10.00"></textarea>
                    </div>
                </div>
                <div class="text-center mt-6">
                    <button type="submit" class="neo-btn px-10 py-4 text-base" style="background:var(--neo-green);">
                        💳 KIRIM BUKTI PEMBAYARAN
                    </button>
                </div>
                <div id="paymentMsg" class="mt-4"></div>
            </form>
        </div>
    </div>
</div>

<script>
let verifiedCandidate = null;

async function verifyCandidate() {
    const q = document.getElementById('regInput').value.trim();
    if (!q) return;
    const result = document.getElementById('verifyResult');
    result.innerHTML = '<div>⏳ Memverifikasi...</div>';

    const resp = await fetch('../pages/api.php?action=cek_status&q=' + encodeURIComponent(q));
    const d = await resp.json();

    if (!d.found) {
        result.innerHTML = '<div style="border:3px solid black;background:#FF2D20;color:white;padding:12px;font-weight:bold;box-shadow:4px 4px 0 black;">❌ Nomor pendaftaran tidak ditemukan.</div>';
        document.getElementById('paymentSection').classList.add('hidden');
        return;
    }

    if (d.status !== 'accepted') {
        const statusMsg = { pending:'Masih menunggu review', document_review:'Sedang diseleksi', rejected:'Tidak diterima', enrolled:'Sudah melakukan daftar ulang', ospek_done:'Proses selesai' };
        result.innerHTML = `<div style="border:3px solid black;background:#FFD60A;padding:12px;font-weight:bold;box-shadow:4px 4px 0 black;">
            ⚠️ Kandidat ini belum bisa daftar ulang.<br>
            <span style="font-size:0.75rem;">Status: ${statusMsg[d.status] || d.status}</span>
        </div>`;
        document.getElementById('paymentSection').classList.add('hidden');
        return;
    }

    verifiedCandidate = d;
    document.getElementById('candidateIdHidden').value = d.id;

    result.innerHTML = `<div style="border:3px solid black;background:#00C853;padding:16px;box-shadow:5px 5px 0 black;">
        <div style="font-family:'Bebas Neue';font-size:1.2rem;">✅ KANDIDAT DIVERIFIKASI</div>
        <div style="font-size:0.8rem;margin-top:4px;"><strong>${d.full_name}</strong> — ${d.faculty} / ${d.major}</div>
        <div style="font-size:0.7rem;color:#006600;">${d.registration_number}</div>
    </div>`;

    // Show fee info
    const fees = getFees(d.faculty);
    let feeHtml = '';
    fees.forEach(f => {
        feeHtml += `<div style="border:3px solid black;box-shadow:4px 4px 0 black;background:${f.bg};padding:16px;text-align:center;">
            <div style="font-size:0.7rem;font-weight:700;">${f.label}</div>
            <div style="font-family:'Bebas Neue';font-size:1.5rem;">${f.amount}</div>
        </div>`;
    });
    document.getElementById('feeInfo').innerHTML = feeHtml;
    document.getElementById('paymentSection').classList.remove('hidden');
}

function getFees(faculty) {
    const feeMap = {
        'Kedokteran': [['SPP per Semester','Rp 12.500.000','#FFD60A'],['Uang Pangkal','Rp 25.000.000','white'],['Biaya Lab','Rp 3.000.000','#f0f0f0']],
        'Teknik':     [['SPP per Semester','Rp 8.500.000','#FFD60A'],['Uang Pangkal','Rp 15.000.000','white'],['Biaya Lab','Rp 2.000.000','#f0f0f0']],
        'default':    [['SPP per Semester','Rp 7.000.000','#FFD60A'],['Uang Pangkal','Rp 10.000.000','white'],['Dana Kemahasiswaan','Rp 1.500.000','#f0f0f0']],
    };
    return (feeMap[faculty] || feeMap['default']).map(f => ({label:f[0], amount:f[1], bg:f[2]}));
}

async function submitPayment(e) {
    e.preventDefault();
    const form = document.getElementById('paymentForm');
    const formData = new FormData(form);
    const msg = document.getElementById('paymentMsg');
    msg.innerHTML = '<div>⏳ Mengirim data...</div>';

    const resp = await fetch('../pages/payment_handler.php', { method:'POST', body: formData });
    const d = await resp.json();

    if (d.success) {
        msg.innerHTML = `<div style="border:3px solid black;background:#00C853;padding:16px;box-shadow:5px 5px 0 black;font-weight:bold;">
            ✅ BUKTI PEMBAYARAN BERHASIL DIKIRIM!<br>
            <span style="font-size:0.75rem;">Tim keuangan akan memverifikasi dalam 1x24 jam. Status kamu akan diupdate menjadi TERDAFTAR setelah diverifikasi.</span>
        </div>`;
        form.reset();
        document.getElementById('paymentSection').classList.add('hidden');
        document.getElementById('verifyResult').innerHTML = '';
        document.getElementById('regInput').value = '';
    } else {
        msg.innerHTML = `<div style="border:3px solid black;background:#FF2D20;color:white;padding:12px;font-weight:bold;box-shadow:4px 4px 0 black;">❌ ${d.error || 'Gagal mengirim. Coba lagi.'}</div>`;
    }
}
</script>
</body>
</html>
