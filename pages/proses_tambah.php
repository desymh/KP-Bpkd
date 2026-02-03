<?php
session_start();
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode   = mysqli_real_escape_string($conn, $_POST['kode_booking']);
    $no_pel = mysqli_real_escape_string($conn, $_POST['no_pelanggan']);
    $h1     = $_POST['harga1'];
    $h2     = $_POST['harga2'];
    $h3     = $_POST['harga3'];
    $ket    = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $user   = $_SESSION['username'];

    // Simpan ke database
    $query = "INSERT INTO booking (kode_booking, no_pelanggan, harga1, harga2, harga3, keterangan) 
              VALUES ('$kode', '$no_pel', '$h1', '$h2', '$h3', '$ket')";

    if (mysqli_query($conn, $query)) {
        $last_id = mysqli_insert_id($conn);
        
        // Simpan ke Log agar halaman Log tidak kosong
        $ket_log = "Menambahkan data booking baru: " . $kode;
        mysqli_query($conn, "INSERT INTO log_booking (booking_id, user, keterangan, tanggal) 
                             VALUES ('$last_id', '$user', '$ket_log', NOW())");

        // Notifikasi otomatis tanpa klik OK
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <body style='font-family: sans-serif;'>
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data Booking Berhasil Ditambahkan',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    timerProgressBar: true
                }).then(() => {
                    window.location.href = 'data_booking.php';
                });
            </script>
        </body>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>