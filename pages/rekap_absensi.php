<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

// Get user role and appropriate data
$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Handle filters
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Build query based on role
$where_clauses = [];
$params = [];
$types = '';

if ($tanggal) {
    $where_clauses[] = "a.tanggal = ?";
    $params[] = $tanggal;
    $types .= 's';
}

if ($status) {
    $where_clauses[] = "a.status = ?";
    $params[] = $status;
    $types .= 's';
}

if ($role === 'guru') {
    // Get teacher's class
    $guru = $conn->query("SELECT id_kelas FROM guru WHERE id_guru = $user_id")->fetch_assoc();
    if ($guru['id_kelas']) {
        $where_clauses[] = "s.id_kelas = ?";
        $params[] = $guru['id_kelas'];
        $types .= 'i';
    }
} elseif ($kelas) {
    $where_clauses[] = "s.id_kelas = ?";
    $params[] = $kelas;
    $types .= 'i';
}

$where_clause = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

// Get attendance data
$query = "SELECT a.*, s.nama as nama_siswa, s.nisn, k.nama_kelas, g.nama as nama_guru 
          FROM absensi a 
          JOIN siswa s ON a.id_siswa = s.id_siswa 
          JOIN kelas k ON s.id_kelas = k.id_kelas 
          LEFT JOIN guru g ON a.id_guru = g.id_guru 
          $where_clause 
          ORDER BY k.nama_kelas, s.nama";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get classes for filter
$classes = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas");

// Get statistics
$stats_query = "SELECT a.status, COUNT(*) as total 
                FROM absensi a 
                JOIN siswa s ON a.id_siswa = s.id_siswa 
                $where_clause 
                GROUP BY a.status";

$stats_stmt = $conn->prepare($stats_query);
if (!empty($params)) {
    $stats_stmt->bind_param($types, ...$params);
}
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();

$stats = ['hadir' => 0, 'sakit' => 0, 'izin' => 0];
while ($row = $stats_result->fetch_assoc()) {
    $stats[$row['status']] = $row['total'];
}
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-chart-bar"></i> Rekap Absensi
        </h2>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $stats['hadir']; ?></h4>
                        <p class="mb-0">Hadir</p>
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
                        <h4><?php echo $stats['sakit']; ?></h4>
                        <p class="mb-0">Sakit</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-thermometer fa-2x"></i>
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
                        <h4><?php echo $stats['izin']; ?></h4>
                        <p class="mb-0">Izin</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-home fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo array_sum($stats); ?></h4>
                        <p class="mb-0">Total</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter"></i> Filter Data
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($tanggal); ?>">
                        </div>
                        
                        <?php if ($role === 'admin'): ?>
                            <div class="col-md-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <select class="form-select" id="kelas" name="kelas">
                                    <option value="">Semua Kelas</option>
                                    <?php while ($class = $classes->fetch_assoc()): ?>
                                        <option value="<?php echo $class['id_kelas']; ?>" <?php echo $kelas == $class['id_kelas'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($class['nama_kelas']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Semua Status</option>
                                <option value="hadir" <?php echo $status == 'hadir' ? 'selected' : ''; ?>>Hadir</option>
                                <option value="sakit" <?php echo $status == 'sakit' ? 'selected' : ''; ?>>Sakit</option>
                                <option value="izin" <?php echo $status == 'izin' ? 'selected' : ''; ?>>Izin</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="rekap_absensi.php" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-table"></i> Data Absensi
                </h5>
                <div>
                    <button class="btn btn-success" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="attendanceTable">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <?php if ($role === 'admin'): ?>
                                    <th>Kelas</th>
                                <?php endif; ?>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Status</th>
                                <th>Metode</th>
                                <th>Waktu</th>
                                <?php if ($role === 'admin'): ?>
                                    <th>Guru</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $no = 1; ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                        <?php if ($role === 'admin'): ?>
                                            <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                        <?php endif; ?>
                                        <td><?php echo htmlspecialchars($row['nisn']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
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
                                        <td><?php echo date('H:i:s', strtotime($row['waktu_input'])); ?></td>
                                        <?php if ($role === 'admin'): ?>
                                            <td><?php echo htmlspecialchars($row['nama_guru'] ?: '-'); ?></td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo $role === 'admin' ? '9' : '7'; ?>" class="text-center text-muted">
                                        Tidak ada data absensi yang ditemukan
                                    </td>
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
function exportToExcel() {
    Swal.fire({
        icon: 'info',
        title: 'Export Excel',
        text: 'Fitur export Excel akan segera tersedia',
        confirmButtonText: 'OK'
    });
    
    // Alternative: Simple CSV export
    const table = document.getElementById('attendanceTable');
    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Get data rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            row.push(td.textContent.trim());
        });
        csv.push(row.join(','));
    });
    
    // Create download link
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'rekap_absensi_' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>

<?php include '../includes/footer.php'; ?>