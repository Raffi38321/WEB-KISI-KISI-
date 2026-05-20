# 🎓 UNIVERSITAS NUSANTARA — Sistem PMB
## University Admissions & Enrollment System

Neobrutalism style · PHP + MySQL + Tailwind CSS

---

## 📁 STRUKTUR PROYEK

```
university-admission/
├── index.php                    ← Halaman utama (form pendaftaran & cek status)
├── database.sql                 ← Schema & sample data database
├── config/
│   └── db.php                   ← Koneksi database & helper functions
├── pages/
│   ├── register.php             ← Handler form pendaftaran
│   ├── api.php                  ← API: cek status, statistik
│   ├── pengumuman.php           ← Halaman pengumuman hasil seleksi
│   ├── pengumuman_api.php       ← API data pengumuman
│   ├── daftar-ulang.php         ← Halaman daftar ulang & pembayaran
│   ├── payment_handler.php      ← Handler upload bukti bayar
│   ├── ospek.php                ← Halaman pendaftaran Ospek
│   ├── ospek_handler.php        ← Handler daftar ospek
│   └── admin/
│       ├── login.php            ← Login admin
│       ├── dashboard.php        ← Dashboard admin (semua fitur)
│       ├── docs_api.php         ← API dokumen kandidat
│       └── logout.php           ← Logout admin
└── uploads/                     ← Folder upload (buat manual, chmod 755)
```

---

## 🚀 CARA INSTALASI

### 1. Persyaratan
- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Web server: Apache/Nginx (atau XAMPP/Laragon)
- Ekstensi PHP: `pdo_mysql`, `fileinfo`, `gd`

### 2. Setup Database
```bash
mysql -u root -p < database.sql
```
atau import via phpMyAdmin.

### 3. Konfigurasi
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // sesuaikan
define('DB_PASS', '');          // sesuaikan
define('DB_NAME', 'university_admission');
```

### 4. Buat Folder Upload
```bash
mkdir -p uploads/payments
chmod -R 755 uploads/
```

### 5. Jalankan
Taruh folder di `htdocs` (XAMPP) atau `www` (Laragon), lalu akses:
```
http://localhost/university-admission/
```

---

## 👤 AKUN ADMIN DEFAULT

| Username  | Password   | Role       |
|-----------|------------|------------|
| admin     | password   | Superadmin |
| reviewer1 | password   | Reviewer   |
| finance1  | password   | Finance    |

> ⚠️ **Ganti password di produksi!** Gunakan `password_hash('newpassword', PASSWORD_DEFAULT)`

---

## 📋 FITUR LENGKAP

### Halaman Publik
| Halaman | URL | Deskripsi |
|---------|-----|-----------|
| Beranda | `/index.php` | Landing page + form daftar + cek status |
| Pengumuman | `/pages/pengumuman.php` | Tabel hasil seleksi semua kandidat |
| Daftar Ulang | `/pages/daftar-ulang.php` | Verifikasi & upload bukti bayar |
| Ospek | `/pages/ospek.php` | Info & form daftar ospek |

### Admin Panel
| Tab | Fitur |
|-----|-------|
| Dashboard | Statistik & kandidat terbaru |
| Kandidat | Kelola semua kandidat, update status, review dokumen |
| Pembayaran | Verifikasi/tolak bukti pembayaran |
| Ospek | Kelola peserta, update kehadiran |

### Alur Status Kandidat
```
pending → document_review → accepted/rejected
                                    ↓ (jika accepted)
                               enrolled (setelah bayar)
                                    ↓
                              ospek_done (setelah daftar ospek)
```

---

## 🗄️ TABEL DATABASE

| Tabel | Deskripsi |
|-------|-----------|
| `candidates` | Data pendaftar |
| `documents` | Dokumen yang diupload |
| `admins` | Akun admin |
| `payments` | Bukti & verifikasi pembayaran |
| `ospek` | Pendaftaran & kehadiran ospek |
| `announcements` | Pengumuman hasil (opsional) |

---

## 🎨 DESIGN SYSTEM (Neobrutalism)

- **Font:** Space Mono (body) + Bebas Neue (heading)
- **Border:** 3px solid black + box-shadow offset
- **Color palette:** Yellow #FFD60A · Blue #0066FF · Red #FF2D20 · Green #00C853 · Orange #FF6B00
- **Background:** Dot grid pattern
- **Hover effect:** translateX/Y(-2px) + expanded shadow

---

## 📞 SUPPORT

Untuk pertanyaan teknis, hubungi tim IT Universitas Nusantara.
