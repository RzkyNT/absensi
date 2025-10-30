<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
requireRole('admin');

// Get statistics
$total_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa")->fetch_assoc()['total'];
$total_guru = $conn->query("SELECT COUNT(*) as total FROM guru")->fetch_assoc()['total'];
$total_kelas = $conn->query("SELECT COUNT(*) as total FROM kelas")->fetch_assoc()['total'];

// Get today's attendance
$today = date('Y-m-d');
$hadir_hari_ini = $conn->query("SELECT COUNT(*) as total FROM absensi WHERE tanggal = '$today' AND status = 'hadir'")->fetch_assoc()['total'];
$sakit_hari_ini = $conn->query("SELECT COUNT(*) as total FROM absensi WHERE tanggal = '$today' AND status = 'sakit'")->fetch_assoc()['total'];
$izin_hari_ini = $conn->query("SELECT COUNT(*) as total FROM absensi WHERE tanggal = '$today' AND status = 'izin'")->fetch_assoc()['total'];
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
        </h2>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_siswa; ?></h4>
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
                        <h4><?php echo $total_guru; ?></h4>
                        <p class="mb-0">Total Guru</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chalkboard-teacher fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_kelas; ?></h4>
                        <p class="mb-0">Total Kelas</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-school fa-2x"></i>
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
                        <h4><?php echo $hadir_hari_ini + $sakit_hari_ini + $izin_hari_ini; ?></h4>
                        <p class="mb-0">Absensi Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's Attendance Overview -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie"></i> Rekap Absensi Hari Ini
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="circle-bg-success mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <h3 class="text-white mb-0"><?php echo $hadir_hari_ini; ?></h3>
                            </div>
                            <h6>Hadir</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="circle-bg-warning mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <h3 class="text-white mb-0"><?php echo $sakit_hari_ini; ?></h3>
                            </div>
                            <h6>Sakit</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="circle-bg-danger mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <h3 class="text-white mb-0"><?php echo $izin_hari_ini; ?></h3>
                            </div>
                            <h6>Izin</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt"></i> Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="rekap_absensi.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-chart-bar"></i> Lihat Rekap Absensi
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-success w-100" onclick="manageData('siswa')">
                            <i class="fas fa-user-plus"></i> Kelola Siswa
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-info w-100" onclick="manageData('guru')">
                            <i class="fas fa-chalkboard-teacher"></i> Kelola Guru
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-warning w-100" onclick="manageData('kelas')">
                            <i class="fas fa-school"></i> Kelola Kelas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function manageData(type) {
    Swal.fire({
        title: 'Fitur dalam pengembangan',
        text: 'Halaman kelola ' + type + ' akan segera tersedia',
        icon: 'info',
        confirmButtonText: 'OK'
    });
}
</script>

<style>
.circle-bg-success {
    background-color: #28a745;
}
.circle-bg-warning {
    background-color: #ffc107;
}
.circle-bg-danger {
    background-color: #dc3545;
}
</style>

<?php include '../includes/footer.php'; ?>