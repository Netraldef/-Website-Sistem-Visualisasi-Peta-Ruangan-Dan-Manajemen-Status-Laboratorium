<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$nama = $_SESSION['nama'];
$sql_pending = "SELECT * FROM peminjaman WHERE status = 'pending' ORDER BY tgl_pengajuan DESC";
$query_pending = mysqli_query($conn, $sql_pending);

$sql_riwayat = "SELECT * FROM peminjaman WHERE status != 'pending' ORDER BY tgl_pengajuan DESC LIMIT 10";
$query_riwayat = mysqli_query($conn, $sql_riwayat);

$total_pending = mysqli_num_rows($query_pending);
$total_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE status != 'pending'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Peminjaman Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="img/ums.png">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <main class="col-lg-9 ms-sm-auto col-xl-10 px-md-4 pt-4">
                
                <div class="mb-4">
                    <h2 class="fw-bold text-dark">Panel Kontrol Admin</h2>
                    <p class="text-muted">Selamat datang, <strong><?php echo $nama; ?></strong>. Kelola semua permintaan peminjaman di sini.</p>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-warning-subtle text-warning rounded-3 me-3 p-3">
                                    <i class="fas fa-hourglass-half fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-0 small">Perlu Approval</h6>
                                    <h4 class="fw-bold mb-0"><?php echo $total_pending; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-success-subtle text-success rounded-3 me-3 p-3">
                                    <i class="fas fa-check-double fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-0 small">Total Selesai</h6>
                                    <h4 class="fw-bold mb-0"><?php echo $total_selesai; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="fas fa-bell me-2"></i>Permintaan Masuk
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4">Peminjam</th>
                                    <th>Ruangan & Lantai</th>
                                    <th>Waktu Pemakaian</th>
                                    <th>Diajukan Pada</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($query_pending) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($query_pending)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold"><?php echo $row['nama_peminjam']; ?></div>
                                            <small class="text-muted">User ID: <?php echo $row['user_id']; ?></small>
                                        </td>
                                        <td>
                                            <div class="text-dark fw-bold"><?php echo $row['nama_ruangan']; ?></div>
                                            <?php 
                                                // Ekstrak nomor lantai dari ID l1_... , l2_...
                                                $nomor_lantai = substr($row['id_ruangan'], 1, 1); 
                                            ?>
                                            <span class="badge bg-info-subtle text-info small">
                                                Lantai <?php echo $nomor_lantai; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-primary fw-bold">
                                                <i class="far fa-clock me-1"></i>
                                                <?php echo date('H:i', strtotime($row['jam_mulai'])); ?> - 
                                                <?php echo date('H:i', strtotime($row['jam_selesai'])); ?>
                                            </div>
                                        </td>
                                        <td class="small text-muted">
                                            <?php echo date('d/m/Y H:i', strtotime($row['tgl_pengajuan'])); ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                                <button type="button" onclick="confirmAction('approve', <?php echo $row['id']; ?>)" class="btn btn-success btn-sm px-3">
                                                    <i class="fas fa-check me-1"></i> Terima
                                                </button>
                                                <button type="button" onclick="confirmAction('reject', <?php echo $row['id']; ?>)" class="btn btn-danger btn-sm px-3">
                                                    <i class="fas fa-times me-1"></i> Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-coffee fa-2x mb-3 d-block"></i>
                                            Belum ada permintaan peminjaman baru.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold text-muted">
                            <i class="fas fa-history me-2"></i>Log Aktivitas Terakhir
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="ps-4">Peminjam</th>
                                    <th>Ruangan</th>
                                    <th>Waktu Pinjam</th>
                                    <th>Status Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row_r = mysqli_fetch_assoc($query_riwayat)): ?>
                                <tr>
                                    <td class="ps-4 small"><?php echo $row_r['nama_peminjam']; ?></td>
                                    <td class="small">
                                        <?php echo $row_r['nama_ruangan']; ?> 
                                        (Lantai <?php echo substr($row_r['id_ruangan'], 1, 1); ?>)
                                    </td>
                                    <td class="small">
                                        <?php echo $row_r['jam_mulai']; ?> - <?php echo $row_r['jam_selesai']; ?>
                                    </td>
                                    <td>
                                        <?php if($row_r['status'] == 'approved'): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2">Disetujui</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function confirmAction(action, id) {
        const isApprove = action === 'approve';
        
        Swal.fire({
            title: isApprove ? 'Setujui Peminjaman?' : 'Tolak Peminjaman?',
            text: isApprove ? "Ruangan akan ditandai sebagai terisi pada jam tersebut." : "Permintaan ini akan dibatalkan.",
            icon: isApprove ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonColor: isApprove ? '#198754' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: isApprove ? 'Ya, Setujui!' : 'Ya, Tolak!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke proses_status.php
                window.location.href = `proses_status.php?id=${id}&action=${action}`;
            }
        });
    }
    </script>    
</body>
</html>