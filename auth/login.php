<?php 
session_start();
include 'config/koneksi.php';

// Menangkap data dari form login
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// Mencari user di tabel 'users'
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    // Jika data ditemukan, buat session
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location:dashboard.php");
} else {
    // Jika tidak ditemukan, balikkan ke login dengan pesan gagal
    header("location:index.php?pesan=gagal");
}
?>