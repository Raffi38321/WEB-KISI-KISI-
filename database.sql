-- =============================================
-- UNIVERSITY ADMISSIONS & ENROLLMENT SYSTEM
-- Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS university_admission CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_admission;

-- CANDIDATES / APPLICANTS
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    birth_date DATE NOT NULL,
    address TEXT NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    major VARCHAR(100) NOT NULL,
    photo_path VARCHAR(500),
    registration_number VARCHAR(20) UNIQUE,
    status ENUM('pending','document_review','accepted','rejected','enrolled','ospek_done') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- DOCUMENTS UPLOADED BY CANDIDATES
CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    doc_type ENUM('ktp','ijazah','raport','pas_foto','surat_keterangan','cv') NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    notes TEXT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
);

-- ADMIN USERS
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('superadmin','reviewer','finance') DEFAULT 'reviewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ANNOUNCEMENTS / RESULTS
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    result ENUM('accepted','rejected') NOT NULL,
    message TEXT,
    announced_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
);

-- PAYMENTS / RE-ENROLLMENT
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_method ENUM('transfer','cash','virtual_account') NOT NULL,
    payment_proof VARCHAR(500),
    status ENUM('pending','verified','failed') DEFAULT 'pending',
    notes TEXT,
    paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    verified_at TIMESTAMP NULL,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
);

-- OSPEK REGISTRATION
CREATE TABLE IF NOT EXISTS ospek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    ospek_batch VARCHAR(50) NOT NULL,
    group_number INT,
    attendance ENUM('registered','attended','absent') DEFAULT 'registered',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
);

-- =============================================
-- DEFAULT ADMIN ACCOUNT (password: admin123)
-- =============================================
INSERT INTO admins (username, password, full_name, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Administrator', 'superadmin'),
('reviewer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Reviewer Berkas', 'reviewer'),
('finance1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Keuangan', 'finance')
ON DUPLICATE KEY UPDATE id=id;

-- SAMPLE DATA
INSERT INTO candidates (full_name, email, phone, birth_date, address, faculty, major, registration_number, status) VALUES
('Budi Santoso', 'budi@email.com', '081234567890', '2005-03-15', 'Jl. Merdeka No.1, Bandung', 'Teknik', 'Teknik Informatika', 'REG-2024-001', 'document_review'),
('Sari Dewi', 'sari@email.com', '081298765432', '2005-07-22', 'Jl. Pahlawan No.5, Surabaya', 'Ekonomi', 'Manajemen', 'REG-2024-002', 'accepted'),
('Ahmad Fauzi', 'ahmad@email.com', '081311223344', '2005-01-10', 'Jl. Sudirman No.12, Jakarta', 'Hukum', 'Ilmu Hukum', 'REG-2024-003', 'enrolled'),
('Rina Marlina', 'rina@email.com', '085678901234', '2005-09-05', 'Jl. Diponegoro No.8, Semarang', 'Kedokteran', 'Pendidikan Dokter', 'REG-2024-004', 'pending'),
('Dimas Pratama', 'dimas@email.com', '087654321098', '2004-12-30', 'Jl. Gatot Subroto No.3, Medan', 'FISIP', 'Ilmu Komunikasi', 'REG-2024-005', 'rejected')
ON DUPLICATE KEY UPDATE id=id;
