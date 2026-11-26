<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Hanya Dosen dan Mahasiswa yang boleh masuk
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'dosen' && $_SESSION['role'] !== 'mahasiswa')) {
    header("Location: index.php");
    exit();
}

$nama = $_SESSION['nama'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// 1. Ambil data Peminjaman Aktif milik user ini (Status: pending)
$sql_aktif = "SELECT * FROM peminjaman WHERE user_id = '$user_id' AND status = 'pending' ORDER BY tgl_pengajuan DESC";
$query_aktif = mysqli_query($conn, $sql_aktif);

// 2. Ambil data Riwayat Selesai milik user ini (Status: approved / rejected)
$sql_riwayat = "SELECT * FROM peminjaman WHERE user_id = '$user_id' AND status != 'pending' ORDER BY tgl_pengajuan DESC LIMIT 5";
$query_riwayat = mysqli_query($conn, $sql_riwayat);

// 3. Hitung statistik kecil untuk user
$total_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE user_id = '$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam - Peminjaman Ruangan</title>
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
                
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark">Halo, <?php echo $nama; ?>!</h2>
                        <p class="text-muted">Status: <span class="badge bg-primary text-uppercase"><?php echo $role; ?></span></p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="lantai_1.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="fas fa-plus-circle me-2"></i>Buat Peminjaman Baru
                        </a>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-info-subtle text-info rounded-3 me-3 p-3">
                                    <i class="fas fa-clipboard-list fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-0 small">Total Peminjaman Saya</h6>
                                    <h4 class="fw-bold mb-0"><?php echo $total_pinjam; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="fas fa-spinner fa-spin me-2 text-warning"></i>Sedang Diproses
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4">Ruangan & Lantai</th>
                                    <th>Waktu Pemakaian</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($query_aktif) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($query_aktif)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?php echo $row['nama_ruangan']; ?></div>
                                            <?php $n_lantai = substr($row['id_ruangan'], 1, 1); ?>
                                            <span class="badge bg-secondary-subtle text-secondary small">Lantai <?php echo $n_lantai; ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-primary">
                                                <?php echo date('H:i', strtotime($row['jam_mulai'])); ?> - 
                                                <?php echo date('H:i', strtotime($row['jam_selesai'])); ?>
                                            </div>
                                            <small class="text-muted"><?php echo date('d M Y', strtotime($row['tgl_pengajuan'])); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning text-dark rounded-pill">
                                                <i class="fas fa-hourglass-half me-1"></i>Menunggu ACC
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" 
                                                    onclick="confirmCancel(<?php echo $row['id']; ?>)" 
                                                    class="btn btn-sm btn-outline-danger border-0 rounded-pill px-3">
                                                <i class="fas fa-times me-1"></i> Batal
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fas fa-calendar-check fa-2x mb-3 d-block opacity-25"></i>
                                            Tidak ada peminjaman yang sedang diproses.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold text-success">
                            <i class="fas fa-check-circle me-2"></i>Riwayat Terakhir
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4">Ruangan</th>
                                    <th>Waktu Pinjam</th>
                                    <th>Status Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($query_riwayat) > 0): ?>
                                    <?php while($row_r = mysqli_fetch_assoc($query_riwayat)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold"><?php echo $row_r['nama_ruangan']; ?></div>
                                            <small class="text-muted">Lantai <?php echo substr($row_r['id_ruangan'], 1, 1); ?></small>
                                        </td>
                                        <td class="small">
                                            <strong><?php echo date('H:i', strtotime($row_r['jam_mulai'])); ?> - <?php echo date('H:i', strtotime($row_r['jam_selesai'])); ?></strong><br>
                                            <span class="text-muted"><?php echo date('d M Y', strtotime($row_r['tgl_pengajuan'])); ?></span>
                                        </td>
                                        <td>
                                            <?php if($row_r['status'] == 'approved'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Disetujui</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Ditolak</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center py-3 text-muted">Belum ada riwayat aktivitas.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function confirmCancel(id) {
        Swal.fire({
            title: 'Batalkan Pengajuan?',
            text: "Permintaan peminjaman ini akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Batalkan!',
            cancelButtonText: 'Kembali',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `proses_batal.php?id=${id}`;
            }
        });
    }
    </script>
</body>
</html>