<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

try {
    // Generate QR token
    $qrData = generateQRToken();
    
    // Include phpqrcode library
    require_once '../vendor/phpqrcode/qrlib.php';
    
    // Create temporary file for QR code
    $tempDir = '../assets/images/temp/';
    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0755, true);
    }
    
    $filename = 'qr_' . time() . '.png';
    $filepath = $tempDir . $filename;
    
    // Generate QR code image
    QRcode::png($qrData, $filepath, QR_ECLEVEL_M, 8);
    
    // Return QR code image URL
    echo json_encode([
        'success' => true,
        'qr_image' => BASE_URL . '/assets/images/temp/' . $filename,
        'qr_data' => $qrData
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal generate QR Code: ' . $e->getMessage()
    ]);
}
?>