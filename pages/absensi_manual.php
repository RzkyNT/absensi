<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
requireRole('guru');

// Get teacher information
$id_guru = $_SESSION['user_id'];
$guru = $conn->query("SELECT g.*, k.nama_kelas FROM guru g LEFT JOIN kelas k ON g.id_kelas = k.id_kelas WHERE g.id_guru = $id_guru")->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $attendances = $_POST['attendance'];
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($attendances as $id_siswa => $status) {
        // Check if already recorded
        $checkStmt = $conn->prepare("SELECT * FROM absensi WHERE id_siswa = ? AND tanggal = ?");
        $checkStmt->bind_param("is", $id_siswa, $tanggal);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows === 0) {
            // Insert new attendance
            $waktu_input = date('Y-m-d H:i:s');
            $stmt = $conn->prepare("INSERT INTO absensi (id_siswa, id_guru, tanggal, status, metode, waktu_input) VALUES (?, ?, ?, ?, 'manual', ?)");
            $stmt->bind_param("iisss", $id_siswa, $id_guru, $tanggal, $status, $waktu_input);
            
            if ($stmt->execute()) {
                $success_count++;
            } else {
                $error_count++;
            }
        } else {
            // Update existing attendance
            $stmt = $conn->prepare("UPDATE absensi SET status = 'manual', metode = 'manual', id_guru = ?, waktu_input = NOW() WHERE id_siswa = ? AND tanggal = ?");
            $stmt->bind_param("iis", $id_guru, $id_siswa, $tanggal);
            
            if ($stmt->execute()) {
                $success_count++;
            } else {
                $error_count++;
            }
        }
    }
    
    if ($success_count > 0) {
        $message = "Berhasil menyimpan absensi untuk $success_count siswa";
        if ($error_count > 0) {
            $message .= ". Gagal untuk $error_count siswa.";
        }
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '$message',
                timer: 3000,
                showConfirmButton: false
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Tidak ada data yang berhasil disimpan'
            });
        </script>";
    }
}

// Get students in teacher's class
$students = [];
if ($guru['id_kelas']) {
    $students = $conn->query("SELECT * FROM siswa WHERE id_kelas = " . $guru['id_kelas'] . " ORDER BY nama");
}
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-check"></i> Absensi Manual
        </h2>
    </div>
</div>

<?php if (!$guru['id_kelas']): ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Anda belum ditugaskan sebagai wali kelas. Hubungi admin untuk pengaturan lebih lanjut.
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-users"></i> Kelas: <?php echo htmlspecialchars($guru['nama_kelas']); ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label">
                                <i class="fas fa-calendar"></i> Tanggal
                            </label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <?php if ($students->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>NISN</th>
                                        <th>Nama Siswa</th>
                                        <th width="150">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php while ($student = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($student['nisn']); ?></td>
                                            <td><?php echo htmlspecialchars($student['nama']); ?></td>
                                            <td>
                                                <select class="form-select" name="attendance[<?php echo $student['id_siswa']; ?>]">
                                                    <option value="hadir">✅ Hadir</option>
                                                    <option value="sakit">🤒 Sakit</option>
                                                    <option value="izin">🏠 Izin</option>
                                                </select>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <button type="button" class="btn btn-secondary" onclick="setAllStatus('hadir')">
                                    <i class="fas fa-check-double"></i> Semua Hadir
                                </button>
                                <button type="button" class="btn btn-warning" onclick="setAllStatus('sakit')">
                                    <i class="fas fa-thermometer"></i> Semua Sakit
                                </button>
                                <button type="button" class="btn btn-info" onclick="setAllStatus('izin')">
                                    <i class="fas fa-home"></i> Semua Izin
                                </button>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Simpan Absensi
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tidak ada siswa di kelas ini.
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function setAllStatus(status) {
    const selects = document.querySelectorAll('select[name^="attendance"]');
    selects.forEach(select => {
        select.value = status;
    });
    
    // Show confirmation
    const statusText = status === 'hadir' ? 'Hadir' : (status === 'sakit' ? 'Sakit' : 'Izin');
    Swal.fire({
        icon: 'info',
        title: 'Status Diubah',
        text: 'Semua siswa diubah menjadi status: ' + statusText,
        timer: 1500,
        showConfirmButton: false
    });
}
</script>

<?php include '../includes/footer.php'; ?>