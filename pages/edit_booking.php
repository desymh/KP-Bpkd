<?php
session_start();
include "../config/koneksi.php";

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: data_booking.php");
    exit;
}

$id = $_GET['id'];

// Query ambil data lama
$query = mysqli_query($conn, "SELECT * FROM booking WHERE id = '$id'");
$d = mysqli_fetch_array($query);

if (!$d) {
    header("Location: data_booking.php");
    exit;
}

// Bagian Pemrosesan Update
$show_success = false;
if (isset($_POST['update'])) {
    $kode    = mysqli_real_escape_string($conn, $_POST['kode_booking']);
    $no_pel  = mysqli_real_escape_string($conn, $_POST['no_pelanggan']);
    $h1      = $_POST['harga1'];
    $h2      = $_POST['harga2'];
    $h3      = $_POST['harga3'];
    $ket     = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $user    = $_SESSION['username'];

    $sql_update = "UPDATE booking SET 
                    kode_booking = '$kode', 
                    no_pelanggan = '$no_pel', 
                    harga1 = '$h1', 
                    harga2 = '$h2', 
                    harga3 = '$h3', 
                    keterangan = '$ket' 
                   WHERE id = '$id'";

    if (mysqli_query($conn, $sql_update)) {
        // SIMPAN KE LOG
        $keterangan_log = "Mengubah data booking: " . $kode;
        mysqli_query($conn, "INSERT INTO log_booking (booking_id, user, keterangan, tanggal) 
                             VALUES ('$id', '$user', '$keterangan_log', NOW())");
        
        $show_success = true; // Tandai untuk memunculkan SweetAlert
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking - BPKD</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="card" style="max-width: 700px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">✏️ Edit Data Booking</h2>
                <a href="data_booking.php" class="btn" style="background: #64748b; color: white; text-decoration: none;">Kembali</a>
            </div>
            
            <form method="POST">
                <div style="margin-bottom: 15px;">
                    <label>Kode Booking</label>
                    <input type="text" name="kode_booking" value="<?= $d['kode_booking']; ?>" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label>No Pelanggan</label>
                    <input type="text" name="no_pelanggan" value="<?= $d['no_pelanggan']; ?>" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label>Harga 1</label>
                        <input type="number" name="harga1" value="<?= $d['harga1']; ?>">
                    </div>
                    <div>
                        <label>Harga 2</label>
                        <input type="number" name="harga2" value="<?= $d['harga2']; ?>">
                    </div>
                    <div>
                        <label>Harga 3</label>
                        <input type="number" name="harga3" value="<?= $d['harga3']; ?>">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" value="<?= $d['keterangan']; ?>">
                </div>

                <button type="submit" name="update" class="btn btn-primary" style="width: 100%; padding: 12px;">
                    💾 Simpan Perubahan
                </button>
            </form>
        </div>
    </main>

    <?php if ($show_success): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data telah diperbarui',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            timerProgressBar: true
        }).then(() => {
            window.location.href = 'data_booking.php';
        });
    </script>
    <?php endif; ?>

</body>
</html>