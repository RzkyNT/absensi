// QR Code Auto Refresh Functionality
let qrRefreshInterval;
let countdownInterval;

function startQRAutoRefresh() {
    // Clear existing intervals
    if (qrRefreshInterval) clearInterval(qrRefreshInterval);
    if (countdownInterval) clearInterval(countdownInterval);
    
    // Load QR Code immediately
    loadQRCode();
    
    // Set up auto refresh every 60 seconds
    qrRefreshInterval = setInterval(() => {
        loadQRCode();
    }, 60000);
}

function loadQRCode() {
    const qrImageElement = document.getElementById('qrImage');
    const timerElement = document.getElementById('qrTimer');
    
    if (!qrImageElement) return;
    
    // Show loading state
    qrImageElement.innerHTML = `
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
    
    // Fetch new QR Code
    fetch('generate_qr.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                qrImageElement.innerHTML = 
                    `<img src="${data.qr_image}" alt="QR Code" class="img-fluid" style="max-width: 300px;">`;
                startCountdown();
            } else {
                qrImageElement.innerHTML = 
                    `<div class="alert alert-danger">${data.message}</div>`;
                timerElement.textContent = 'Gagal memuat QR Code';
            }
        })
        .catch(error => {
            console.error('Error loading QR Code:', error);
            qrImageElement.innerHTML = 
                `<div class="alert alert-danger">Gagal memuat QR Code</div>`;
            timerElement.textContent = 'Terjadi kesalahan';
        });
}

function startCountdown() {
    const timerElement = document.getElementById('qrTimer');
    if (!timerElement) return;
    
    let seconds = 60;
    
    // Clear existing countdown
    if (countdownInterval) clearInterval(countdownInterval);
    
    countdownInterval = setInterval(() => {
        seconds--;
        
        if (seconds > 0) {
            timerElement.textContent = `QR Code berlaku dalam ${seconds} detik`;
            timerElement.className = 'text-muted';
        } else if (seconds === 0) {
            timerElement.textContent = 'Memperbarui QR Code...';
            timerElement.className = 'text-warning';
        } else {
            timerElement.textContent = 'QR Code kadaluarsa';
            timerElement.className = 'text-danger';
        }
    }, 1000);
}

function stopQRAutoRefresh() {
    if (qrRefreshInterval) {
        clearInterval(qrRefreshInterval);
        qrRefreshInterval = null;
    }
    if (countdownInterval) {
        clearInterval(countdownInterval);
        countdownInterval = null;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Only start if we're on the QR attendance page
    if (window.location.pathname.includes('absensi_qr.php')) {
        startQRAutoRefresh();
    }
});

// Clean up when page is unloaded
window.addEventListener('beforeunload', function() {
    stopQRAutoRefresh();
});

// Handle page visibility changes
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        // Pause refresh when page is not visible
        stopQRAutoRefresh();
    } else {
        // Resume refresh when page becomes visible
        if (window.location.pathname.includes('absensi_qr.php')) {
            startQRAutoRefresh();
        }
    }
});

// Export functions for use in other scripts
window.QRRefresh = {
    start: startQRAutoRefresh,
    stop: stopQRAutoRefresh,
    load: loadQRCode,
    refresh: function() {
        stopQRAutoRefresh();
        startQRAutoRefresh();
    }
};