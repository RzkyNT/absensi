<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
requireRole('guru');

// Get teacher information
$id_guru = $_SESSION['user_id'];
$guru = $conn->query("SELECT g.*, k.nama_kelas FROM guru g LEFT JOIN kelas k ON g.id_kelas = k.id_kelas WHERE g.id_guru = $id_guru")->fetch_assoc();

// Get today's attendance for teacher's class
$today = date('Y-m-d');
if ($guru['id_kelas']) {
    $total_siswa_kelas = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE id_kelas = " . $guru['id_kelas'])->fetch_assoc()['total'];
    $hadir_hari_ini = $conn->query("SELECT COUNT(*) as total FROM absensi a JOIN siswa s ON a.id_siswa = s.id_siswa WHERE a.tanggal = '$today' AND a.status = 'hadir' AND s.id_kelas = " . $guru['id_kelas'])->fetch_assoc()['total'];
    $sakit_hari_ini = $conn->query("SELECT COUNT(*) as total FROM absensi a JOIN siswa s ON a.id_siswa = s.id_siswa WHERE a.tanggal = '$today' AND a.status = 'sakit' AND s.id_kelas = " . $guru['id_kelas'])->fetch_assoc()['total'];
    $izin_hari_ini = $conn->query("SELECT COUNT(*) as total FROM absensi a JOIN siswa s ON a.id_siswa = s.id_siswa WHERE a.tanggal = '$today' AND a.status = 'izin' AND s.id_kelas = " . $guru['id_kelas'])->fetch_assoc()['total'];
} else {
    $total_siswa_kelas = 0;
    $hadir_hari_ini = 0;
    $sakit_hari_ini = 0;
    $izin_hari_ini = 0;
}
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Dashboard Guru
        </h2>
    </div>
</div>

<!-- Welcome Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h4>
                        <p class="mb-0">
                            <i class="fas fa-id-badge"></i> NIP: <?php echo htmlspecialchars($guru['nip']); ?>
                            <?php if ($guru['nama_kelas']): ?>
                                | <i class="fas fa-school"></i> Kelas: <?php echo htmlspecialchars($guru['nama_kelas']); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chalkboard-teacher fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_siswa_kelas; ?></h4>
                        <p class="mb-0">Total Siswa</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $hadir_hari_ini; ?></h4>
                        <p class="mb-0">Hadir Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $sakit_hari_ini; ?></h4>
                        <p class="mb-0">Sakit Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-thermometer fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $izin_hari_ini; ?></h4>
                        <p class="mb-0">Izin Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-home fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-check"></i> Absensi Manual
                </h5>
            </div>
            <div class="card-body text-center">
                <p class="mb-3">Lakukan absensi manual untuk siswa di kelas Anda</p>
                <a href="absensi_manual.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-edit"></i> Mulai Absensi Manual
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar"></i> Rekap Absensi
                </h5>
            </div>
            <div class="card-body text-center">
                <p class="mb-3">Lihat rekapitulasi absensi siswa kelas Anda</p>
                <a href="rekap_absensi.php" class="btn btn-success btn-lg">
                    <i class="fas fa-chart-line"></i> Lihat Rekap
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>

<?php include '../includes/footer.php'; ?>