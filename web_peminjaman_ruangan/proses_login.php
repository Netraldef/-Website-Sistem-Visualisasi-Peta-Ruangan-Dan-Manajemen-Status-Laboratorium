<?php
session_start();
include 'koneksi.php';

// Ambil data dari form login
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    
    // Simpan info user ke session
    // Perbaikan: Ganti $row menjadi $data agar user_id tidak kosong
    $_SESSION['user_id'] = $data['id']; 
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];

    // Selaraskan Pengalihan (Redirect) berdasarkan Role
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        // Dosen dan Mahasiswa pergi ke halaman yang sama
        header("Location: peminjam_dashboard.php");
    }
    exit(); // Selalu gunakan exit setelah header location
    
} else {
    echo "<script>alert('Username atau Password Salah!'); window.location='index.php';</script>";
}
?>