<?php
session_start();
include 'koneksi.php';

// Ambil data dari URL (GET)
$id_ruangan   = $_GET['id_ruangan'] ?? '';
$nama_ruangan = $_GET['nama_ruangan'] ?? '';
$jam_mulai    = $_GET['jam_mulai'] ?? '';
$jam_selesai  = $_GET['jam_selesai'] ?? '';
$user_id      = $_SESSION['user_id'] ?? '';
$nama_peminjam = $_SESSION['nama'] ?? '';

// Pastikan data tidak kosong sebelum diproses
if (!empty($id_ruangan) && !empty($jam_mulai) && !empty($jam_selesai)) {
    
    // 1. Definisikan variabel $sql (Tabel peminjaman)
    $sql = "INSERT INTO peminjaman (user_id, nama_peminjam, id_ruangan, nama_ruangan, jam_mulai, jam_selesai, status) 
            VALUES ('$user_id', '$nama_peminjam', '$id_ruangan', '$nama_ruangan', '$jam_mulai', '$jam_selesai', 'pending')";
    
    // 2. Eksekusi query
    if (mysqli_query($conn, $sql)) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <body style='font-family: sans-serif;'>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pengajuan ruangan sedang menunggu approval admin.',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    window.location.href = 'peminjam_dashboard.php';
                });
            </script>
        </body>";
    } else {
        echo "Error Database: " . mysqli_error($conn);
    }

} else {
    // Jika data dari URL ternyata kosong
    echo "<script>alert('Data tidak lengkap!'); window.history.back();</script>";
}
?>