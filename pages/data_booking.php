<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['login'])) { header("Location: ../index.php"); exit; }

$keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$query_str = "SELECT * FROM booking " . ($keyword ? "WHERE kode_booking LIKE '%$keyword%'" : "") . " ORDER BY id DESC";
$data = mysqli_query($conn, $query_str);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Booking - BPKD</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="sidebar">
        <h2>BPKD SYSTEM</h2>
        <ul class="nav-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="data_booking.php" class="active">📋 Data Booking</a></li>
            <li><a href="log_booking.php">📜 Log Perubahan</a></li>
            <li><a href="../auth/logout.php" style="color:#ffa4a4">🚪 Logout</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>📋 Data Monitoring Booking</h2>
            <a href="tambah_booking.php" class="btn btn-primary">+ Tambah Data</a>
        </div>

        <div class="card">
            <form method="GET" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="search" placeholder="Cari Kode Booking..." value="<?= $keyword ?>" style="margin:0; width: 300px;">
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if($keyword) echo "<a href='data_booking.php' class='btn' style='background:#eee'>Reset</a>"; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>No Pelanggan</th>
                        <th>Harga 1</th>
                        <th>Harga 2</th>
                        <th>Harga 3</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($d = mysqli_fetch_array($data)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td style="font-weight: bold; color: var(--primary);"><?= $d['kode_booking']; ?></td>
                        <td><?= $d['no_pelanggan']; ?></td>
                        <td><?= number_format($d['harga1']); ?></td>
                        <td><?= number_format($d['harga2']); ?></td>
                        <td><?= number_format($d['harga3']); ?></td>
                        <td><small><?= $d['keterangan'] ?: '-'; ?></small></td>
                        <td><a href="edit_booking.php?id=<?= $d['id']; ?>" class="btn btn-primary" style="padding: 4px 8px; font-size: 11px;">✏️ Edit</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>