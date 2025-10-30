<?php
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isGuru() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'guru';
}

function isSiswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'siswa';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
}

function requireRole($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("Location: index.php");
        exit();
    }
}

function generateRandomToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function generateQRToken() {
    global $conn;
    
    // Clean expired tokens
    $conn->query("DELETE FROM token_qr WHERE waktu_expired < NOW()");
    
    // Generate new token
    $token = generateRandomToken();
    $waktu_buat = date('Y-m-d H:i:s');
    $waktu_expired = date('Y-m-d H:i:s', strtotime('+' . QR_EXPIRE_TIME . ' seconds'));
    
    // Save token to database
    $stmt = $conn->prepare("INSERT INTO token_qr (token, waktu_buat, waktu_expired, is_used) VALUES (?, ?, ?, 0)");
    $stmt->bind_param("sss", $token, $waktu_buat, $waktu_expired);
    $stmt->execute();
    
    // Create QR data
    $qrData = [
        'token' => base64_encode($token),
        'expires' => strtotime($waktu_expired)
    ];
    
    return json_encode($qrData);
}

function verifyQRToken($token) {
    global $conn;
    
    // Decode token
    $decodedToken = base64_decode($token);
    if (!$decodedToken) {
        return ['valid' => false, 'message' => 'Token tidak valid'];
    }
    
    // Check token in database
    $stmt = $conn->prepare("SELECT * FROM token_qr WHERE token = ? AND is_used = 0 AND waktu_expired > NOW()");
    $stmt->bind_param("s", $decodedToken);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ['valid' => false, 'message' => 'Token tidak valid atau sudah kadaluarsa'];
    }
    
    // Mark token as used
    $updateStmt = $conn->prepare("UPDATE token_qr SET is_used = 1 WHERE token = ?");
    $updateStmt->bind_param("s", $decodedToken);
    $updateStmt->execute();
    
    return ['valid' => true, 'message' => 'Token valid'];
}

function saveAttendance($id_siswa, $status = 'hadir', $metode = 'qr') {
    global $conn;
    
    $tanggal = date('Y-m-d');
    $waktu_input = date('Y-m-d H:i:s');
    
    // Check if already attended today
    $checkStmt = $conn->prepare("SELECT * FROM absensi WHERE id_siswa = ? AND tanggal = ?");
    $checkStmt->bind_param("is", $id_siswa, $tanggal);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        return ['success' => false, 'message' => 'Siswa sudah melakukan absensi hari ini'];
    }
    
    // Insert attendance
    $stmt = $conn->prepare("INSERT INTO absensi (id_siswa, tanggal, status, metode, waktu_input) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $id_siswa, $tanggal, $status, $metode, $waktu_input);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Absensi berhasil disimpan'];
    } else {
        return ['success' => false, 'message' => 'Gagal menyimpan absensi'];
    }
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function showAlert($type, $message) {
    echo "<script>
        Swal.fire({
            icon: '$type',
            title: '$message',
            showConfirmButton: false,
            timer: 2000
        });
    </script>";
}
?>