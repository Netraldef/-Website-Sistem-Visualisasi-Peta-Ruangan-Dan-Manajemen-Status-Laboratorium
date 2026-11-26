<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['role'])) { header("Location: index.php"); exit(); }
$role = $_SESSION['role'];
$nama = $_SESSION['nama'];
// ----------------------------------------------
$nomer_lantai = "4"; 
$file_svg = "lantai_" . $nomer_lantai . ".svg";
$id_prefix = "l" . $nomer_lantai; 
// ----------------------------------------------
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lantai <?php echo $nomer_lantai; ?> - Denah Interaktif</title>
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
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <h2 class="fw-bold mb-0 text-dark">Eksplorasi Lantai <?php echo $nomer_lantai; ?></h2>
                    <p class="text-muted mb-0">Klik pada area ruangan untuk melihat detail dan meminjam.</p>
                </div>
                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb mb-0 bg-white p-2 rounded-pill shadow-sm px-3">
                        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Lantai <?php echo $nomer_lantai; ?></li>
                    </ol>
                </nav>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-success me-2">&nbsp;</span>
                        <small class="text-muted me-3">Tersedia</small>
                        <span class="badge bg-warning me-2">&nbsp;</span>
                        <small class="text-muted me-3">Pending</small>
                        <span class="badge bg-danger me-2">&nbsp;</span>
                        <small class="text-muted">Terisi</small>
                    </div>
                </div>
                <div class="card-body bg-white p-0 text-center">
                    <div class="svg-wrapper p-3" style="overflow-x: auto;">
                        <object id="svg-lantai" data="<?php echo $file_svg; ?>" type="image/svg+xml" style="width:100%; min-width: 600px; height: auto;">
                            Browser tidak mendukung SVG.
                        </object>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="modalPinjam" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary text-white p-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-door-open me-2"></i>Informasi Ruangan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="icon-circle bg-light text-primary mb-3 mx-auto" style="width: 70px; height: 70px; line-height: 70px; border-radius: 50%; font-size: 1.5rem;">
                    <i class="fas fa-clock"></i>
                </div>
                <h6 class="text-muted mb-1">ID Ruangan: <span id="id-ruang-text"></span></h6>
                <h2 id="nama-ruang-display" class="fw-bold text-dark mb-4">...</h2>

                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jam Mulai</label>
                        <input type="time" id="jam_mulai" class="form-control rounded-3" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jam Selesai</label>
                        <input type="time" id="jam_selesai" class="form-control rounded-3" required>
                    </div>
                </div>
                
                <div class="alert alert-info border-0 rounded-3 small mt-3">
                    <i class="fas fa-info-circle me-2"></i>Maksimal peminjaman adalah jam operasional kampus.
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 justify-content-center">
                <button type="button" class="btn btn-light px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
                <button type="button" id="btn-konfirmasi" class="btn btn-primary px-4 rounded-pill fw-bold shadow">Ajukan Peminjaman</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const svgObject = document.getElementById('svg-lantai');
    const myModal = new bootstrap.Modal(document.getElementById('modalPinjam'));
    const namaDisplay = document.getElementById('nama-ruang-display');
    const idDisplay = document.getElementById('id-ruang-text');
    const btnKonfirmasi = document.getElementById('btn-konfirmasi');

    svgObject.addEventListener('load', function() {
        const svgDoc = svgObject.contentDocument;
        const listRuangan = svgDoc.querySelectorAll('[id*="<?php echo $id_prefix; ?>"]'); 

        listRuangan.forEach(ruangan => {
            ruangan.style.cursor = "pointer";
            
            ruangan.addEventListener('click', function() {
                let idFull = this.getAttribute('id'); 
                let namaMurni = idFull.split('_').pop(); 

                idDisplay.innerText = idFull;
                namaDisplay.innerText = "Ruang " + namaMurni;
                myModal.show();

                btnKonfirmasi.onclick = function() {
                    let jMulai = document.getElementById('jam_mulai').value;
                    let jSelesai = document.getElementById('jam_selesai').value;

                    if (jMulai === "" || jSelesai === "") {
                        Swal.fire({ icon: 'warning', title: 'Waktu Kosong', text: 'Pilih jam!' });
                        return;
                    }
                    window.location.href = "proses_pinjam.php?id_ruangan=" + 
                                            encodeURIComponent(idFull) + 
                                            "&nama_ruangan=" + 
                                            encodeURIComponent(namaMurni) + 
                                            "&jam_mulai=" + jMulai +
                                            "&jam_selesai=" + jSelesai;
                };
            });
        });
    });
</script>
</body>
</html>