<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['login'])) { header("Location: ../index.php"); exit; }

$data = mysqli_query($conn, "SELECT l.*, b.kode_booking FROM log_booking l LEFT JOIN booking b ON l.booking_id = b.id ORDER BY l.tanggal DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Log - BPKD</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="card">
            <h2>📜 Log Perubahan Data</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>User</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($d = mysqli_fetch_array($data)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= $d['kode_booking'] ?? 'Data Terhapus'; ?></strong></td>
                        <td><?= $d['user']; ?></td>
                        <td><?= $d['keterangan']; ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($d['tanggal'])); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>