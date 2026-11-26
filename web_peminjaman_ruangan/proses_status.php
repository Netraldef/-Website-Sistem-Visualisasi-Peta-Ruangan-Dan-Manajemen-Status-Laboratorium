<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$action = $_GET['action'];
$status_baru = ($action === 'approve') ? 'approved' : 'rejected';

$query = "UPDATE peminjaman SET status = '$status_baru' WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    // Tampilan sukses tanpa alert browser
    echo "
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Status peminjaman telah diperbarui.',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.href = 'admin_dashboard.php';
            });
        </script>
    </body>
    </html>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>