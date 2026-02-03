<nav class="sidebar">
    <h2 style="font-size: 18px; color: white; text-align: center; padding: 20px 0; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 10px;">BPKD SYSTEM</h2>
    
    <ul class="nav-menu" style="list-style: none; padding: 0; margin: 0;">
        <li>
            <a href="dashboard.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : '' ?>">
                📊 Dashboard
            </a>
        </li>
        <li>
            <a href="data_booking.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'data_booking.php' || basename($_SERVER['PHP_SELF']) == 'tambah_booking.php' || basename($_SERVER['PHP_SELF']) == 'edit_booking.php') ? 'active' : '' ?>">
                📋 Data Booking
            </a>
        </li>
        <li>
            <a href="laporan.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'laporan.php') ? 'active' : '' ?>">
                🖨️ Laporan
            </a>
        </li>
        <li>
            <a href="log_booking.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'log_booking.php') ? 'active' : '' ?>">
                📜 Log Perubahan
            </a>
        </li>
        <li>
            <a href="../auth/logout.php" style="color: #ffa4a4 !important;">
                🚪 Logout
            </a>
        </li>
    </ul>
</nav>