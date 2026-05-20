<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIVERSITAS NUSANTARA — Pendaftaran Mahasiswa Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Bebas+Neue&family=Inter:wght@400;600;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --neo-black: #0a0a0a;
            --neo-white: #f5f0e8;
            --neo-yellow: #FFD60A;
            --neo-blue: #0066FF;
            --neo-red: #FF2D20;
            --neo-green: #00C853;
            --neo-orange: #FF6B00;
            --neo-purple: #7B2FBE;
            --border: 3px solid var(--neo-black);
            --shadow: 5px 5px 0px var(--neo-black);
            --shadow-lg: 8px 8px 0px var(--neo-black);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Space Mono', monospace;
            background-color: var(--neo-white);
            background-image: 
                radial-gradient(circle, #0a0a0a 1px, transparent 1px);
            background-size: 28px 28px;
            color: var(--neo-black);
            overflow-x: hidden;
        }

        .neo-card {
            border: var(--border);
            box-shadow: var(--shadow);
            background: white;
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .neo-card:hover {
            transform: translate(-3px, -3px);
            box-shadow: 8px 8px 0px var(--neo-black);
        }

        .neo-btn {
            border: 3px solid var(--neo-black);
            box-shadow: 4px 4px 0px var(--neo-black);
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.1s;
            display: inline-block;
        }
        .neo-btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0px var(--neo-black);
        }
        .neo-btn:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px var(--neo-black);
        }

        .neo-input {
            border: 3px solid var(--neo-black);
            font-family: 'Space Mono', monospace;
            background: white;
            outline: none;
            width: 100%;
            padding: 10px 14px;
            box-shadow: 3px 3px 0px var(--neo-black);
        }
        .neo-input:focus {
            box-shadow: 5px 5px 0px var(--neo-blue);
            border-color: var(--neo-blue);
        }

        .neo-select {
            border: 3px solid var(--neo-black);
            font-family: 'Space Mono', monospace;
            background: white;
            width: 100%;
            padding: 10px 14px;
            box-shadow: 3px 3px 0px var(--neo-black);
            appearance: none;
            cursor: pointer;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            letter-spacing: 2px;
        }

        .marquee-wrapper {
            overflow: hidden;
            background: var(--neo-black);
            border-top: 3px solid var(--neo-black);
            border-bottom: 3px solid var(--neo-black);
        }
        .marquee {
            display: flex;
            animation: marquee 20s linear infinite;
            white-space: nowrap;
        }
        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        .step-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            line-height: 1;
            color: var(--neo-yellow);
            -webkit-text-stroke: 3px var(--neo-black);
        }

        .zigzag-bg {
            position: relative;
        }
        .zigzag-bg::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 0; right: 0;
            height: 15px;
            background: repeating-linear-gradient(
                -45deg,
                var(--neo-yellow) 0 10px,
                transparent 10px 20px
            );
        }

        .hero-counter {
            animation: countUp 0.5s ease-out;
        }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in {
            animation: fadeSlideIn 0.5s ease-out forwards;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: var(--neo-white);
            border: 4px solid var(--neo-black);
            box-shadow: 12px 12px 0 var(--neo-black);
            max-width: 700px;
            width: 95%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .tag {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border: 2px solid var(--neo-black);
            display: inline-block;
        }

        .alert-banner {
            border: 3px solid var(--neo-black);
            box-shadow: 5px 5px 0 var(--neo-black);
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav style="background: var(--neo-yellow); border-bottom: 4px solid var(--neo-black);" class="sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div style="background: var(--neo-black); border: 3px solid var(--neo-black);" class="w-10 h-10 flex items-center justify-center">
                <span style="color: var(--neo-yellow); font-family: 'Bebas Neue'; font-size:1.4rem;">UN</span>
            </div>
            <div>
                <div style="font-family:'Bebas Neue'; font-size:1.2rem; letter-spacing:2px;">UNIVERSITAS NUSANTARA</div>
                <div style="font-size:0.6rem;" class="font-bold">SISTEM PENERIMAAN MAHASISWA BARU</div>
            </div>
        </div>
        <div class="flex gap-2 items-center">
            <a href="#alur" class="neo-btn px-4 py-2 text-xs" style="background:white;">ALUR PMB</a>
            <a href="#daftar" class="neo-btn px-4 py-2 text-xs" style="background:var(--neo-black); color:var(--neo-yellow);">DAFTAR SEKARANG</a>
            <a href="pages/admin/login.php" class="neo-btn px-3 py-2 text-xs" style="background:var(--neo-red); color:white;">ADMIN</a>
        </div>
    </div>
</nav>

<!-- ===== MARQUEE ===== -->
<div class="marquee-wrapper py-2">
    <div class="marquee">
        <?php for($i=0;$i<2;$i++): ?>
        <span class="text-white font-bold text-sm mx-6" style="font-family:'Bebas Neue'; font-size:1rem; letter-spacing:2px;">📚 PENDAFTARAN MAHASISWA BARU 2024/2025 &nbsp;★&nbsp; KUOTA TERBATAS &nbsp;★&nbsp; DAFTAR SEKARANG &nbsp;★&nbsp; BEASISWA TERSEDIA &nbsp;★&nbsp; 6 FAKULTAS TERBAIK &nbsp;★&nbsp; AKREDITASI A &nbsp;★&nbsp;</span>
        <?php endfor; ?>
    </div>
</div>

<!-- ===== HERO ===== -->
<section style="background:var(--neo-blue);" class="border-b-4 border-black py-16 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10" style="background: repeating-linear-gradient(45deg, white 0 4px, transparent 4px 20px);"></div>
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="animate-in">
            <div class="tag mb-4" style="background:var(--neo-yellow);">TA 2024/2025</div>
            <h1 style="font-family:'Bebas Neue'; font-size:4.5rem; color:white; line-height:1; -webkit-text-stroke:2px var(--neo-black);">
                WUJUDKAN<br>MASA DEPANMU<br><span style="color:var(--neo-yellow);">BERSAMA KAMI</span>
            </h1>
            <p class="text-white mt-4 text-sm leading-relaxed" style="max-width:420px;">
                Daftarkan diri kamu sekarang dan jadilah bagian dari ribuan mahasiswa berprestasi di Universitas Nusantara.
            </p>
            <div class="flex gap-4 mt-8 flex-wrap">
                <a href="#daftar" class="neo-btn px-8 py-4" style="background:var(--neo-yellow); color:var(--neo-black); font-size:1rem;">
                    🎓 DAFTAR SEKARANG
                </a>
                <a href="#cek" class="neo-btn px-8 py-4" style="background:white; color:var(--neo-black); font-size:1rem;">
                    🔍 CEK STATUS
                </a>
            </div>
        </div>
        <!-- Stats -->
        <div class="grid grid-cols-2 gap-4">
            <?php
            $stats = [
                ['num'=>'12K+', 'label'=>'Alumni Sukses', 'bg'=>'var(--neo-yellow)', 'color'=>'black'],
                ['num'=>'6', 'label'=>'Fakultas Unggulan', 'bg'=>'white', 'color'=>'black'],
                ['num'=>'98%', 'label'=>'Tingkat Kepuasan', 'bg'=>'var(--neo-black)', 'color'=>'var(--neo-yellow)'],
                ['num'=>'A', 'label'=>'Akreditasi BAN-PT', 'bg'=>'var(--neo-red)', 'color'=>'white'],
            ];
            foreach($stats as $s): ?>
            <div class="neo-card p-6 text-center" style="background:<?= $s['bg'] ?>; color:<?= $s['color'] ?>;">
                <div style="font-family:'Bebas Neue'; font-size:3rem; line-height:1;"><?= $s['num'] ?></div>
                <div style="font-size:0.7rem; font-weight:700;"><?= $s['label'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== ALUR PMB ===== -->
<section id="alur" class="py-16 border-b-4 border-black">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <div class="tag mb-3" style="background:var(--neo-red); color:white;">PROSES PMB</div>
            <h2 class="section-title text-5xl">ALUR PENERIMAAN MAHASISWA BARU</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $steps = [
                [
                    'num'=>'01','title'=>'Pendaftaran Online','icon'=>'💻',
                    'desc'=>'Isi formulir pendaftaran dan upload dokumen persyaratan secara online.',
                    'bg'=>'var(--neo-yellow)','action'=>'Daftar Sekarang','href'=>'#daftar'
                ],
                [
                    'num'=>'02','title'=>'Seleksi Berkas','icon'=>'📋',
                    'desc'=>'Tim kami akan mereview dokumen dan berkas yang kamu upload dalam 3-5 hari kerja.',
                    'bg'=>'white','action'=>'Cek Status','href'=>'#cek'
                ],
                [
                    'num'=>'03','title'=>'Pengumuman Hasil','icon'=>'📢',
                    'desc'=>'Hasil seleksi berkas diumumkan melalui email dan portal ini.',
                    'bg'=>'var(--neo-blue)','action'=>'Lihat Pengumuman','href'=>'pages/pengumuman.php'
                ],
                [
                    'num'=>'04','title'=>'Daftar Ulang & Bayar','icon'=>'💳',
                    'desc'=>'Kandidat diterima wajib melakukan daftar ulang dan pembayaran SPP.',
                    'bg'=>'var(--neo-green)','action'=>'Daftar Ulang','href'=>'pages/daftar-ulang.php'
                ],
                // Row 2 — spanning full
            ];
            foreach($steps as $i => $step): 
                $isBlue = $step['bg'] === 'var(--neo-blue)';
            ?>
            <div class="neo-card p-6" style="background:<?= $step['bg'] ?>; <?= $isBlue ? 'color:white' : '' ?>">
                <div class="step-number" style="<?= $isBlue ? 'color:var(--neo-yellow)' : '' ?>"><?= $step['num'] ?></div>
                <div class="text-4xl my-2"><?= $step['icon'] ?></div>
                <h3 style="font-family:'Bebas Neue'; font-size:1.5rem; letter-spacing:1px; margin-bottom:8px;"><?= $step['title'] ?></h3>
                <p style="font-size:0.75rem; line-height:1.6; margin-bottom:16px;"><?= $step['desc'] ?></p>
                <a href="<?= $step['href'] ?>" class="neo-btn px-4 py-2 text-xs" 
                   style="background:var(--neo-black); color:var(--neo-yellow);">
                    <?= $step['action'] ?> →
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- OSPEK CARD - full width -->
        <div class="neo-card p-8 mt-6" style="background:var(--neo-orange);">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="text-center md:text-left flex-1">
                    <div class="step-number" style="color:white; -webkit-text-stroke:3px var(--neo-black);">05</div>
                    <h3 style="font-family:'Bebas Neue'; font-size:2rem; letter-spacing:2px;">OSPEK — ORIENTASI KAMPUS</h3>
                    <p style="font-size:0.8rem; max-width:500px; line-height:1.6;" class="mt-2">
                        Selamat datang di keluarga besar Universitas Nusantara! Ikuti program orientasi untuk mengenal lingkungan kampus, teman baru, dan budaya akademik.
                    </p>
                    <a href="pages/ospek.php" class="neo-btn px-6 py-3 text-sm mt-4 inline-block" style="background:white; color:var(--neo-black);">
                        🎉 DAFTAR OSPEK →
                    </a>
                </div>
                <div class="grid grid-cols-3 gap-3 flex-1">
                    <?php $oinfo = [['📅','3 Hari','Pelaksanaan'],['👥','500+','Peserta'],['🏆','Seru','& Berkesan']];
                    foreach($oinfo as $o): ?>
                    <div class="neo-card p-4 text-center" style="background:white;">
                        <div class="text-3xl"><?= $o[0] ?></div>
                        <div style="font-family:'Bebas Neue'; font-size:1.5rem;"><?= $o[1] ?></div>
                        <div style="font-size:0.65rem; font-weight:700;"><?= $o[2] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CEK STATUS ===== -->
<section id="cek" class="py-16 border-b-4 border-black" style="background:var(--neo-black);">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <div class="tag mb-3" style="background:var(--neo-green); color:black;">STATUS PENDAFTARAN</div>
        <h2 class="section-title text-4xl" style="color:var(--neo-yellow);">CEK STATUS PENDAFTARANMU</h2>
        <p class="text-white text-sm mt-3 mb-8">Masukkan nomor pendaftaran atau email yang kamu daftarkan</p>

        <div class="neo-card p-8" style="background:var(--neo-white);">
            <div class="flex gap-3">
                <input type="text" id="searchInput" class="neo-input" placeholder="Contoh: REG-2024-0001 atau email@domain.com">
                <button onclick="cekStatus()" class="neo-btn px-6 py-3 whitespace-nowrap" style="background:var(--neo-yellow);">
                    🔍 CEK
                </button>
            </div>
            <div id="statusResult" class="mt-6 hidden"></div>
        </div>
    </div>
</section>

<!-- ===== FORM PENDAFTARAN ===== -->
<section id="daftar" class="py-16 border-b-4 border-black zigzag-bg" style="background:#f0ffe0;">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-10">
            <div class="tag mb-3" style="background:var(--neo-blue); color:white;">STEP 1</div>
            <h2 class="section-title text-5xl">FORMULIR PENDAFTARAN</h2>
            <p class="text-sm mt-2">Isi data dengan benar dan lengkap</p>
        </div>

        <div class="neo-card p-8" style="background:white;">
            <?php if (isset($_GET['success'])): ?>
            <div class="alert-banner p-4 mb-6" style="background:var(--neo-green);">
                <strong>✅ PENDAFTARAN BERHASIL!</strong><br>
                Nomor Pendaftaran kamu: <strong><?= htmlspecialchars($_GET['reg_num'] ?? '') ?></strong><br>
                <span style="font-size:0.75rem;">Simpan nomor ini untuk cek status pendaftaran.</span>
            </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
            <div class="alert-banner p-4 mb-6" style="background:var(--neo-red); color:white;">
                <strong>❌ ERROR:</strong> <?= htmlspecialchars($_GET['error'] ?? '') ?>
            </div>
            <?php endif; ?>

            <form action="pages/register.php" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- DATA DIRI -->
                    <div class="md:col-span-2">
                        <div class="tag mb-4" style="background:var(--neo-black); color:var(--neo-yellow);">DATA DIRI</div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Nama Lengkap *</label>
                        <input type="text" name="full_name" class="neo-input" placeholder="Nama sesuai KTP" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Email *</label>
                        <input type="email" name="email" class="neo-input" placeholder="email@domain.com" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">No. HP *</label>
                        <input type="tel" name="phone" class="neo-input" placeholder="0812XXXXXXXX" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Tanggal Lahir *</label>
                        <input type="date" name="birth_date" class="neo-input" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold mb-2 uppercase">Alamat Lengkap *</label>
                        <textarea name="address" class="neo-input" rows="3" placeholder="Jl. Nama Jalan No.XX, Kota, Provinsi" required></textarea>
                    </div>

                    <!-- PILIHAN PRODI -->
                    <div class="md:col-span-2">
                        <div class="tag my-4" style="background:var(--neo-blue); color:white;">PILIHAN PROGRAM STUDI</div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Fakultas *</label>
                        <select name="faculty" class="neo-select" required onchange="updateMajors(this)">
                            <option value="">-- Pilih Fakultas --</option>
                            <option value="Teknik">Teknik</option>
                            <option value="Ekonomi">Ekonomi & Bisnis</option>
                            <option value="Hukum">Hukum</option>
                            <option value="Kedokteran">Kedokteran</option>
                            <option value="FISIP">FISIP</option>
                            <option value="Pendidikan">Keguruan & Ilmu Pendidikan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-2 uppercase">Program Studi *</label>
                        <select name="major" id="majorSelect" class="neo-select" required>
                            <option value="">-- Pilih Prodi --</option>
                        </select>
                    </div>

                    <!-- DOKUMEN -->
                    <div class="md:col-span-2">
                        <div class="tag my-4" style="background:var(--neo-orange); color:white;">UPLOAD DOKUMEN</div>
                        <div class="neo-card p-4" style="background:#fff8f0;">
                            <p class="text-xs mb-3">📌 Format: JPG, PNG, PDF | Maks 5MB per file</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php
                                $docs = [
                                    ['ktp','📛 KTP / Kartu Identitas'],
                                    ['ijazah','📜 Ijazah / SKL'],
                                    ['raport','📊 Raport Semester 1-5'],
                                    ['pas_foto','📷 Pas Foto (3x4)'],
                                ];
                                foreach($docs as $d): ?>
                                <div>
                                    <label class="block text-xs font-bold mb-1"><?= $d[1] ?></label>
                                    <input type="file" name="doc_<?= $d[0] ?>" accept=".jpg,.jpeg,.png,.pdf" class="neo-input text-xs py-2">
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <div class="md:col-span-2 text-center mt-4">
                        <button type="submit" class="neo-btn px-12 py-4 text-lg" style="background:var(--neo-black); color:var(--neo-yellow);">
                            🎓 KIRIM PENDAFTARAN
                        </button>
                        <p class="text-xs mt-3 text-gray-500">Dengan mendaftar, kamu menyetujui syarat & ketentuan yang berlaku</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer style="background:var(--neo-black); border-top:4px solid black;" class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 style="font-family:'Bebas Neue'; font-size:1.5rem; color:var(--neo-yellow); letter-spacing:2px;">UNIVERSITAS NUSANTARA</h3>
                <p class="text-gray-400 text-xs mt-2 leading-relaxed">Jl. Pendidikan No.1, Kota Universitas<br>Telp: (021) 1234-5678<br>Email: pmb@univnusantara.ac.id</p>
            </div>
            <div>
                <h4 class="text-white font-bold text-xs uppercase mb-3">Tautan Cepat</h4>
                <?php foreach(['#alur'=>'Alur PMB','#daftar'=>'Daftar Online','#cek'=>'Cek Status','pages/pengumuman.php'=>'Pengumuman','pages/ospek.php'=>'Info Ospek'] as $href=>$label): ?>
                <a href="<?=$href?>" class="block text-gray-400 text-xs hover:text-yellow-400 mb-1 transition-colors"><?=$label?></a>
                <?php endforeach; ?>
            </div>
            <div>
                <h4 class="text-white font-bold text-xs uppercase mb-3">Jadwal Penting</h4>
                <?php $jadwal = [['Pendaftaran','1 Jan - 31 Mar 2024'],['Seleksi Berkas','1 Apr - 14 Apr 2024'],['Pengumuman','20 Apr 2024'],['Daftar Ulang','21-30 Apr 2024'],['Ospek','5-7 Agt 2024']];
                foreach($jadwal as $j): ?>
                <div class="flex justify-between text-xs mb-2">
                    <span class="text-gray-400"><?=$j[0]?></span>
                    <span class="text-white font-bold"><?=$j[1]?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="border-t-2 border-gray-700 mt-8 pt-6 flex justify-between items-center">
            <span class="text-gray-500 text-xs">© 2024 Universitas Nusantara. All rights reserved.</span>
            <div class="tag" style="background:var(--neo-yellow); font-size:0.65rem;">v1.0.0</div>
        </div>
    </div>
</footer>

<script>
// Faculty → Major mapping
const majors = {
    'Teknik': ['Teknik Informatika','Teknik Elektro','Teknik Sipil','Teknik Mesin','Teknik Kimia'],
    'Ekonomi': ['Manajemen','Akuntansi','Ekonomi Pembangunan','Bisnis Digital'],
    'Hukum': ['Ilmu Hukum','Hukum Bisnis','Hukum Internasional'],
    'Kedokteran': ['Pendidikan Dokter','Keperawatan','Farmasi','Kesehatan Masyarakat'],
    'FISIP': ['Ilmu Komunikasi','Ilmu Politik','Sosiologi','Hubungan Internasional','Administrasi Publik'],
    'Pendidikan': ['Pendidikan Matematika','Pendidikan Bahasa Indonesia','Pendidikan Bahasa Inggris','PGSD'],
};

function updateMajors(sel) {
    const major = document.getElementById('majorSelect');
    major.innerHTML = '<option value="">-- Pilih Prodi --</option>';
    const list = majors[sel.value] || [];
    list.forEach(m => {
        const opt = document.createElement('option');
        opt.value = m; opt.textContent = m;
        major.appendChild(opt);
    });
}

async function cekStatus() {
    const query = document.getElementById('searchInput').value.trim();
    if (!query) return;
    const result = document.getElementById('statusResult');
    result.className = 'mt-6';
    result.innerHTML = '<div class="text-center py-4" style="font-family:Space Mono">⏳ Mencari data...</div>';

    try {
        const resp = await fetch('pages/api.php?action=cek_status&q=' + encodeURIComponent(query));
        const data = await resp.json();

        if (data.found) {
            const statusColors = {
                'pending':'#FFD60A','document_review':'#0066FF','accepted':'#00C853',
                'rejected':'#FF2D20','enrolled':'#7B2FBE','ospek_done':'#FF6B00'
            };
            const statusLabel = {
                'pending':'⏳ Menunggu Review','document_review':'🔍 Seleksi Berkas',
                'accepted':'✅ DITERIMA','rejected':'❌ Ditolak',
                'enrolled':'🎓 Terdaftar','ospek_done':'🎉 Ospek Selesai'
            };
            const bg = statusColors[data.status] || '#ccc';
            result.innerHTML = `
                <div style="border:3px solid black;box-shadow:5px 5px 0 black;background:white;padding:20px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                        <div>
                            <div style="font-family:'Bebas Neue',sans-serif;font-size:1.3rem;">${data.full_name}</div>
                            <div style="font-size:0.7rem;color:gray;">${data.registration_number} &bull; ${data.faculty} / ${data.major}</div>
                        </div>
                        <div style="background:${bg};border:3px solid black;padding:8px 16px;font-weight:700;font-size:0.85rem;box-shadow:3px 3px 0 black;">
                            ${statusLabel[data.status] || data.status}
                        </div>
                    </div>
                    <div style="margin-top:12px;padding:12px;background:#f5f5f5;border:2px solid #ccc;font-size:0.75rem;">
                        📅 Terdaftar: ${data.created_at}<br>
                        🏛️ ${data.faculty} — ${data.major}
                    </div>
                </div>
            `;
        } else {
            result.innerHTML = '<div style="border:3px solid black;background:#FFD60A;padding:16px;font-weight:bold;box-shadow:4px 4px 0 black;">⚠️ Data tidak ditemukan. Periksa kembali nomor atau email pendaftaran kamu.</div>';
        }
    } catch(e) {
        result.innerHTML = '<div style="border:3px solid black;background:#FF2D20;color:white;padding:16px;font-weight:bold;box-shadow:4px 4px 0 black;">❌ Terjadi kesalahan. Coba lagi.</div>';
    }
}

document.getElementById('searchInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') cekStatus();
});
</script>
</body>
</html>
