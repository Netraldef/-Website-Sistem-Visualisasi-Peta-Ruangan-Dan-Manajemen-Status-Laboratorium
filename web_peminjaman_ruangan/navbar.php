<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm sticky-top">
    <div class="container-fluid px-4">
        <button class="btn btn-outline-light me-3 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
            <i class="fas fa-bars"></i>
        </button>

        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-map-marked-alt me-2"></i> PEMINJAMAN RUANGAN
        </a>

        <div class="ms-auto text-white small d-none d-sm-block">
            <span class="opacity-75">Halo,</span> 
            <span class="fw-bold"><?php echo $nama; ?></span> 
            <span class="badge bg-white text-primary ms-2" style="font-size: 0.7rem;">
                <?php echo strtoupper($_SESSION['role'] ?? 'USER'); ?>
            </span>
        </div>
    </div>
</nav>