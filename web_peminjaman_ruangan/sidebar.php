<div class="col-lg-3 col-xl-2 px-0 bg-white sidebar-wrapper shadow-sm offcanvas-lg offcanvas-start" 
     tabindex="-1" id="sidebarMenu" 
     aria-labelledby="sidebarMenuLabel" 
     data-bs-scroll="true" 
     data-bs-backdrop="false"> 
    <div class="offcanvas-header d-lg-none border-bottom">
        <h5 class="offcanvas-title fw-bold text-primary" id="sidebarMenuLabel">Menu Navigasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
    </div>

    <div class="sidebar-content p-3 offcanvas-body flex-column">
        <div class="text-center mb-4 d-none d-lg-block">
            <div class="p-3 bg-primary bg-gradient rounded-3 shadow-sm">
                <i class="fas fa-building fa-2x text-white"></i>
                <h6 class="text-white mt-2 mb-0 fw-bold small">PEMINJAMAN RUANGAN</h6>
            </div>
        </div>

        <h6 class="sidebar-heading px-3 mt-2 mb-2 text-muted text-uppercase small fw-bold">Menu Utama</h6>
        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <?php 
                    $role = $_SESSION['role'] ?? '';
                    $dashboard_link = ($role === 'admin') ? 'admin_dashboard.php' : 'peminjam_dashboard.php';
                    $current_page = basename($_SERVER['PHP_SELF']);
                ?>
                <a class="nav-link d-flex align-items-center <?php echo ($current_page == $dashboard_link) ? 'active-link' : 'text-dark'; ?>" 
                   href="<?php echo $dashboard_link; ?>">
                    <i class="fas fa-chart-line me-3"></i> Dashboard
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading px-3 mt-2 mb-2 text-muted text-uppercase small fw-bold">Pilih Lokasi Pinjam</h6>
        <ul class="nav flex-column mb-2">
            <?php for($i=1; $i<=5; $i++): 
                $file_lantai = "lantai_" . $i . ".php";
            ?>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center <?php echo ($current_page == $file_lantai) ? 'active-link' : 'text-dark'; ?>" 
                   href="<?php echo $file_lantai; ?>">
                    <i class="fas fa-layer-group me-3"></i> Lantai <?php echo $i; ?>
                </a>
            </li>
            <?php endfor; ?>
        </ul>
        
        <div class="mt-auto pt-4 border-top">
             <a href="logout.php" class="nav-link text-danger fw-bold" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="fas fa-sign-out-alt me-3"></i> Logout
             </a>
        </div>
    </div>
</div>