<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Get JSON input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!isset($data['token'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Token tidak ditemukan'
    ]);
    exit();
}

$token = $data['token'];

try {
    // Verify QR token
    $verification = verifyQRToken($token);
    
    if ($verification['valid']) {
        // Get student ID from session
        if (!isLoggedIn() || !isSiswa()) {
            echo json_encode([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk melakukan absensi'
            ]);
            exit();
        }
        
        $id_siswa = $_SESSION['user_id'];
        
        // Save attendance
        $attendance = saveAttendance($id_siswa, 'hadir', 'qr');
        
        if ($attendance['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Absensi berhasil dicatat'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $attendance['message']
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => $verification['message']
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>