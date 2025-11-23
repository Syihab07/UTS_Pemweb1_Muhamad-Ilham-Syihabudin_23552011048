<?php
// includes/navbar.php - File navbar yang akan di-include di semua halaman
// Menampilkan menu navigasi website

// Fungsi untuk menentukan halaman aktif
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page) ? 'active' : '';
}
?>
<!-- Navbar / Menu Navigasi -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
    <img src="assets/images/logo bulat.png" alt="Logo" style="height: 40px; width: auto; margin-right: 10px;">
    <strong>Student Cultural Day</strong>
</a>
        
        <!-- Toggle button untuk mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Menu Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isActive('index.php'); ?>" href="index.php">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                
                <!-- Tentang -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isActive('about.php'); ?>" href="about.php">
                        <i class="fas fa-info-circle me-1"></i>Tentang
                    </a>
                </li>
                
                <!-- Program -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isActive('program.php'); ?>" href="program.php">
                        <i class="fas fa-calendar-alt me-1"></i>Program
                    </a>
                </li>
                
                <!-- Galeri -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isActive('gallery.php'); ?>" href="gallery.php">
                        <i class="fas fa-images me-1"></i>Galeri
                    </a>
                </li>
                
                <!-- Kontak -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isActive('contact.php'); ?>" href="contact.php">
                        <i class="fas fa-envelope me-1"></i>Kontak
                    </a>
                </li>
                
                <!-- Tombol Daftar -->
                <li class="nav-item">
                    <a class="btn btn-primary ms-lg-2" href="register.php">
                        <i class="fas fa-user-plus me-1"></i>Daftar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>