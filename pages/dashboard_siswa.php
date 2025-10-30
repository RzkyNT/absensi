<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
requireRole('siswa');

// Get student information
$id_siswa = $_SESSION['user_id'];
$siswa = $conn->query("SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas WHERE s.id_siswa = $id_siswa")->fetch_assoc();

// Check if already attended today
$today = date('Y-m-d');
$attendance_today = $conn->query("SELECT * FROM absensi WHERE id_siswa = $id_siswa AND tanggal = '$today'")->fetch_assoc();

// Get attendance history for last 7 days
$attendance_history = $conn->query("SELECT * FROM absensi WHERE id_siswa = $id_siswa AND tanggal >= DATE_SUB('$today', INTERVAL 7 DAY) ORDER BY tanggal DESC");
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Dashboard Siswa
        </h2>
    </div>
</div>

<!-- Welcome Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h4>
                        <p class="mb-0">
                            <i class="fas fa-id-card"></i> NISN: <?php echo htmlspecialchars($siswa['nisn']); ?>
                            <?php if ($siswa['nama_kelas']): ?>
                                | <i class="fas fa-school"></i> Kelas: <?php echo htmlspecialchars($siswa['nama_kelas']); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-graduate fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's Attendance Status -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-day"></i> Status Absensi Hari Ini
                </h5>
            </div>
            <div class="card-body">
                <?php if ($attendance_today): ?>
                    <div class="alert alert-<?php echo $attendance_today['status'] == 'hadir' ? 'success' : ($attendance_today['status'] == 'sakit' ? 'warning' : 'info'); ?> text-center">
                        <i class="fas fa-<?php echo $attendance_today['status'] == 'hadir' ? 'check-circle' : ($attendance_today['status'] == 'sakit' ? 'thermometer-half' : 'home'); ?> fa-3x mb-2"></i>
                        <h4>Anda sudah absen hari ini</h4>
                        <p class="mb-0">
                            Status: <strong><?php echo ucfirst($attendance_today['status']); ?></strong> | 
                            Metode: <strong><?php echo ucfirst($attendance_today['metode']); ?></strong> | 
                            Waktu: <?php echo date('H:i', strtotime($attendance_today['waktu_input'])); ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="text-center">
                        <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                        <h4>Belum Absen Hari Ini</h4>
                        <p class="text-muted mb-3">Silakan lakukan absensi dengan metode QR Code</p>
                        <a href="absensi_qr.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-qrcode"></i> Absen Sekarang
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-qrcode"></i> Absensi QR
                </h5>
            </div>
            <div class="card-body text-center">
                <p class="mb-3">Scan QR Code untuk melakukan absensi</p>
                <a href="absensi_qr.php" class="btn btn-primary btn-lg <?php echo $attendance_today ? 'disabled' : ''; ?>">
                    <i class="fas fa-camera"></i> Scan QR Code
                </a>
                <?php if ($attendance_today): ?>
                    <small class="text-muted d-block mt-2">Anda sudah absen hari ini</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history"></i> Riwayat Absensi
                </h5>
            </div>
            <div class="card-body text-center">
                <p class="mb-3">Lihat riwayat absensi 7 hari terakhir</p>
                <button class="btn btn-info btn-lg" onclick="showHistory()">
                    <i class="fas fa-list"></i> Lihat Riwayat
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Attendance History (Hidden by default) -->
<div class="row" id="historySection" style="display: none;">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history"></i> Riwayat Absensi 7 Hari Terakhir
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Metode</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($attendance_history->num_rows > 0): ?>
                                <?php while ($row = $attendance_history->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] == 'hadir' ? 'success' : ($row['status'] == 'sakit' ? 'warning' : 'info'); ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo ucfirst($row['metode']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('H:i', strtotime($row['waktu_input'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data absensi</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showHistory() {
    const historySection = document.getElementById('historySection');
    if (historySection.style.display === 'none') {
        historySection.style.display = 'block';
        historySection.scrollIntoView({ behavior: 'smooth' });
    } else {
        historySection.style.display = 'none';
    }
}
</script>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}
</style>

<?php include '../includes/footer.php'; ?>