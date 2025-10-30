<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
requireRole('siswa');

// Check if already attended today
$today = date('Y-m-d');
$id_siswa = $_SESSION['user_id'];
$attendance_today = $conn->query("SELECT * FROM absensi WHERE id_siswa = $id_siswa AND tanggal = '$today'")->fetch_assoc();

if ($attendance_today) {
    // Redirect to dashboard if already attended
    header("Location: dashboard_siswa.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-qrcode"></i> Absensi QR Code
        </h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-camera"></i> Scan QR Code untuk Absensi
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <p class="text-muted">Pilih metode scan yang tersedia:</p>
                </div>
                
                <!-- QR Code Display Area -->
                <div class="mb-4" id="qrDisplay">
                    <div class="text-center">
                        <div id="qrImage" class="mb-3">
                            <!-- QR Code will be loaded here -->
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <small class="text-muted" id="qrTimer">QR Code akan dimuat...</small>
                    </div>
                </div>
                
                <!-- Scanner Buttons -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <button class="btn btn-success btn-lg w-100" onclick="startCameraScanner()">
                            <i class="fas fa-camera"></i> Scan dengan Kamera
                        </button>
                    </div>
                    <div class="col-md-6 mb-3">
                        <button class="btn btn-info btn-lg w-100" onclick="refreshQR()">
                            <i class="fas fa-sync"></i> Refresh QR
                        </button>
                    </div>
                </div>
                
                <!-- Camera Scanner (Hidden by default) -->
                <div id="cameraScanner" style="display: none;">
                    <div class="mb-3">
                        <h6>Arahkan kamera ke QR Code</h6>
                    </div>
                    <div id="qr-reader" style="width: 100%;"></div>
                    <button class="btn btn-secondary mt-3" onclick="stopCameraScanner()">
                        <i class="fas fa-stop"></i> Stop Scanner
                    </button>
                </div>
                
                <!-- Instructions -->
                <div class="alert alert-info mt-4">
                    <h6><i class="fas fa-info-circle"></i> Petunjuk:</h6>
                    <ul class="mb-0 text-start">
                        <li>QR Code akan diperbarui otomatis setiap 60 detik</li>
                        <li>Gunakan tombol "Scan dengan Kamera" untuk memindai QR Code</li>
                        <li>Pastikan QR Code terlihat jelas di kamera</li>
                        <li>QR Code hanya berlaku selama 60 detik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let html5QrcodeScanner = null;

// Load QR Code on page load
document.addEventListener('DOMContentLoaded', function() {
    loadQRCode();
    // Auto refresh every 60 seconds
    setInterval(loadQRCode, 60000);
});

function loadQRCode() {
    fetch('generate_qr.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('qrImage').innerHTML = 
                    `<img src="${data.qr_image}" alt="QR Code" class="img-fluid" style="max-width: 300px;">`;
                startCountdown();
            } else {
                document.getElementById('qrImage').innerHTML = 
                    `<div class="alert alert-danger">${data.message}</div>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('qrImage').innerHTML = 
                `<div class="alert alert-danger">Gagal memuat QR Code</div>`;
        });
}

function startCountdown() {
    let seconds = 60;
    const timerElement = document.getElementById('qrTimer');
    
    const countdown = setInterval(() => {
        seconds--;
        timerElement.textContent = `QR Code berlaku dalam ${seconds} detik`;
        
        if (seconds <= 0) {
            clearInterval(countdown);
            timerElement.textContent = 'Memperbarui QR Code...';
            loadQRCode();
        }
    }, 1000);
}

function refreshQR() {
    document.getElementById('qrImage').innerHTML = 
        '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    loadQRCode();
}

function startCameraScanner() {
    document.getElementById('cameraScanner').style.display = 'block';
    document.getElementById('qrDisplay').style.display = 'none';
    
    html5QrcodeScanner = new Html5Qrcode("qr-reader");
    
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            const cameraId = devices[0].id;
            
            html5QrcodeScanner.start(
                cameraId,
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                (decodedText, decodedResult) => {
                    // QR Code scanned successfully
                    verifyToken(decodedText);
                },
                (errorMessage) => {
                    // Handle scan error silently
                }
            ).catch((err) => {
                console.error(`Unable to start scanning: ${err}`);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Tidak dapat mengakses kamera. Pastikan Anda telah memberikan izin kamera.'
                });
            });
        }
    }).catch(err => {
        console.error(`Error getting cameras: ${err}`);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Tidak dapat menemukan kamera perangkat.'
        });
    });
}

function stopCameraScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.stop().then(() => {
            html5QrcodeScanner.clear();
            document.getElementById('cameraScanner').style.display = 'none';
            document.getElementById('qrDisplay').style.display = 'block';
        }).catch((err) => {
            console.error(`Failed to stop scanning: ${err}`);
        });
    }
}

function verifyToken(qrData) {
    try {
        const data = JSON.parse(qrData);
        const token = data.token;
        
        if (!token) {
            throw new Error('Invalid QR Code format');
        }
        
        // Send token to verification endpoint
        fetch('verifikasi_qr.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ token: token })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Absensi Berhasil!',
                    text: result.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'dashboard_siswa.php';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Absensi Gagal',
                    text: result.message
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat memverifikasi QR Code'
            });
        });
        
        // Stop scanner after successful scan
        stopCameraScanner();
        
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'QR Code Tidak Valid',
            text: 'QR Code yang dipindai tidak valid untuk sistem absensi ini'
        });
    }
}
</script>

<?php include '../includes/footer.php'; ?>