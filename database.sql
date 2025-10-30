-- Database: absensi_sd
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS absensi_sd;
USE absensi_sd;

-- Table: users (unified login for all roles)
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL,
    id_ref INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: kelas
CREATE TABLE kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) UNIQUE NOT NULL,
    wali_kelas INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wali_kelas) REFERENCES guru(id_guru) ON DELETE SET NULL
);

-- Table: guru
CREATE TABLE guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nip VARCHAR(20) UNIQUE NOT NULL,
    id_kelas INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE SET NULL
);

-- Table: siswa
CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    nisn VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    id_kelas INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE
);

-- Table: absensi
CREATE TABLE absensi (
    id_absen INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT NOT NULL,
    id_guru INT NULL,
    tanggal DATE NOT NULL,
    status ENUM('hadir', 'sakit', 'izin') NOT NULL,
    metode ENUM('qr', 'manual') NOT NULL,
    waktu_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE SET NULL,
    UNIQUE KEY unique_attendance (id_siswa, tanggal)
);

-- Table: token_qr
CREATE TABLE token_qr (
    id_token INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(255) UNIQUE NOT NULL,
    waktu_buat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    waktu_expired TIMESTAMP NOT NULL,
    is_used BOOLEAN DEFAULT FALSE,
    INDEX idx_token (token),
    INDEX idx_expired (waktu_expired),
    INDEX idx_used (is_used)
);

-- Insert sample data

-- Insert classes
INSERT INTO kelas (nama_kelas) VALUES 
('1A'), ('1B'), ('2A'), ('2B'), ('3A'), ('3B'), ('4A'), ('4B'), ('5A'), ('5B'), ('6A'), ('6B');

-- Insert teachers
INSERT INTO guru (nama, nip, id_kelas) VALUES 
('Ahmad Sujadi', '198001012005011001', 1),
('Siti Nurhaliza', '198502152010012001', 2),
('Budi Santoso', '198303202008011001', 3),
('Dewi Lestari', '198704252012022001', 4),
('Eko Prasetyo', '198205102007011001', 5);

-- Insert students
INSERT INTO siswa (nisn, nama, id_kelas) VALUES 
('0012345678', 'Ahmad Rizki', 1),
('0012345679', 'Siti Aminah', 1),
('0012345680', 'Budi Cahyono', 1),
('0012345681', 'Dewi Ratnasari', 1),
('0012345682', 'Eko Wijaya', 2),
('0012345683', 'Fitri Handayani', 2),
('0012345684', 'Gunawan Setiawan', 2),
('0012345685', 'Hana Permata', 2),
('0012345686', 'Ibrahim Khalil', 3),
('0012345687', 'Julia Rahmawati', 3);

-- Insert admin user (password: admin123)
INSERT INTO users (username, password_hash, role, id_ref) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 0);

-- Insert teacher users (password: guru123)
INSERT INTO users (username, password_hash, role, id_ref) VALUES 
('ahmad.sujadi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 1),
('siti.nurhaliza', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 2),
('budi.santoso', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 3),
('dewi.lestari', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 4),
('eko.prasetyo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', 5);

-- Insert student users (password: siswa123)
INSERT INTO users (username, password_hash, role, id_ref) VALUES 
('ahmad.rizki', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 1),
('siti.aminah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 2),
('budi.cahyono', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 3),
('dewi.ratnasari', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 4),
('eko.wijaya', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 5),
('fitri.handayani', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 6),
('gunawan.setiawan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 7),
('hana.permata', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 8),
('ibrahim.khalil', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 9),
('julia.rahmawati', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 10);

-- Create indexes for better performance
CREATE INDEX idx_absensi_tanggal ON absensi(tanggal);
CREATE INDEX idx_absensi_siswa_tanggal ON absensi(id_siswa, tanggal);
CREATE INDEX idx_siswa_kelas ON siswa(id_kelas);
CREATE INDEX idx_users_role ON users(role);

-- Create view for attendance summary
CREATE VIEW v_attendance_summary AS
SELECT 
    k.nama_kelas,
    a.tanggal,
    COUNT(*) as total_siswa,
    SUM(CASE WHEN a.status = 'hadir' THEN 1 ELSE 0 END) as hadir,
    SUM(CASE WHEN a.status = 'sakit' THEN 1 ELSE 0 END) as sakit,
    SUM(CASE WHEN a.status = 'izin' THEN 1 ELSE 0 END) as izin
FROM absensi a
JOIN siswa s ON a.id_siswa = s.id_siswa
JOIN kelas k ON s.id_kelas = k.id_kelas
GROUP BY k.nama_kelas, a.tanggal
ORDER BY a.tanggal DESC, k.nama_kelas;