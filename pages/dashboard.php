<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

// 1. Ambil Total Semua Data Booking
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM booking");
$data_total = mysqli_fetch_assoc($query_total);

// 2. Ambil Total Riwayat Perubahan (Log)
$query_log = mysqli_query($conn, "SELECT COUNT(*) as total FROM log_booking");
$data_log = mysqli_fetch_assoc($query_log);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - BPKD</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body style="font-family: 'Inter', sans-serif;">

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="card" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: white; border: none; padding: 30px;">
            <h1 style="margin: 0; font-size: 28px;">Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
            <p style="margin-top: 10px; opacity: 0.9; font-size: 16px;">
                Sistem Monitoring Data Booking BPKD | <strong><?= date('d F Y'); ?></strong>
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 25px;">
            
            <div class="card" style="border-left: 6px solid #1e3a8a; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <p style="color: #64748b; font-weight: 600; font-size: 14px; margin: 0; letter-spacing: 0.5px;">TOTAL DATA BOOKING</p>
                    <h2 style="font-size: 36px; margin: 10px 0; color: #1e293b;"><?= $data_total['total']; ?></h2>
                </div>
                <div style="font-size: 40px; opacity: 0.2;">📋</div>
            </div>

            <div class="card" style="border-left: 6px solid #f59e0b; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <p style="color: #64748b; font-weight: 600; font-size: 14px; margin: 0; letter-spacing: 0.5px;">RIWAYAT PERUBAHAN</p>
                    <h2 style="font-size: 36px; margin: 10px 0; color: #1e293b;"><?= $data_log['total']; ?></h2>
                </div>
                <div style="font-size: 40px; opacity: 0.2;">📜</div>
            </div>

            <div class="card" style="border-left: 6px solid #10b981; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <p style="color: #64748b; font-weight: 600; font-size: 14px; margin: 0; letter-spacing: 0.5px;">WAKTU SISTEM</p>
                    <h2 id="clock" style="font-size: 36px; margin: 10px 0; color: #1e293b;">00:00:00</h2>
                </div>
                <div style="font-size: 40px; opacity: 0.2;">⏰</div>
            </div>

        </div>

        <div class="card" style="margin-top: 25px; border-top: 4px solid #1e3a8a;">
            <h3 style="margin-top: 0; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                🚀 Quick Actions
            </h3>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <a href="tambah_booking.php" class="btn btn-primary" style="text-decoration: none;">+ Tambah Booking Baru</a>
                <a href="laporan.php" class="btn" style="background: #ecf0f1; color: #2c3e50; text-decoration: none; padding: 10px 20px; border-radius: 6px;">📥 Download Laporan</a>
            </div>
        </div>
    </main>

    <script>
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').innerText = h + ":" + m + ":" + s;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>

</body>
</html>