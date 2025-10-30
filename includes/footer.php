    </div>
    
    <!-- Footer -->
    <?php if (isLoggedIn()): ?>
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © 2024 Sistem Absensi SD - All Rights Reserved
        </div>
    </footer>
    <?php endif; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- HTML5 QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    
    <?php if (basename($_SERVER['PHP_SELF']) === 'absensi_qr.php'): ?>
    <script src="assets/js/qr_refresh.js"></script>
    <?php endif; ?>
</body>
</html>