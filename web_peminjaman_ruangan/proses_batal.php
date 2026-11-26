<?php
session_start();
include 'koneksi.php';

$id_pinjam = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Pastikan yang menghapus adalah pemiliknya sendiri dan statusnya masih pending
$query = "DELETE FROM peminjaman WHERE id = '$id_pinjam' AND user_id = '$user_id' AND status = 'pending'";

if (mysqli_query($conn, $query)) {
    header("Location: peminjam_dashboard.php?msg=dibatalkan");
} else {
    echo "Gagal membatalkan.";
}
?>