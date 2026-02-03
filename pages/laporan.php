<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../index.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan - BPKD</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="card" style="max-width: 500px;">
            <h2>🖨️ Cetak Laporan Excel</h2>
            <p>Pilih bulan dan tahun laporan.</p>
            <form action="export_excel.php" method="GET">
                <select name="bulan" required>
                    <?php for($m=1; $m<=12; $m++) echo "<option value='$m'>Bulan $m</option>"; ?>
                </select>
                <select name="tahun" required>
                    <?php for($y=2024; $y<=2026; $y++) echo "<option value='$y'>$y</option>"; ?>
                </select>
                <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 10px;">📥 Download Excel</button>
            </form>
        </div>
    </main>
</body>
</html>