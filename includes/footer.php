<?php
// includes/footer.php - Footer yang akan di-include di semua halaman
// Menampilkan informasi footer dan link penting
?>
<!-- Footer -->
<footer class="footer bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <!-- About Section -->
            <div class="col-lg-4 col-md-6">
                <h5 class="mb-3"><i class="fas fa-masks-theater me-2"></i>Student Cultural Day</h5>
                <p>Acara tahunan Universitas Teknologi Bandung yang menampilkan keberagaman budaya Indonesia melalui seni dan pertunjukan.</p>
                <div class="social-links mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-youtube fa-lg"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-3">Menu</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php" class="text-white-50"><i class="fas fa-angle-right me-2"></i>Beranda</a></li>
                    <li><a href="about.php" class="text-white-50"><i class="fas fa-angle-right me-2"></i>Tentang</a></li>
                    <li><a href="program.php" class="text-white-50"><i class="fas fa-angle-right me-2"></i>Program</a></li>
                    <li><a href="gallery.php" class="text-white-50"><i class="fas fa-angle-right me-2"></i>Galeri</a></li>
                    <li><a href="contact.php" class="text-white-50"><i class="fas fa-angle-right me-2"></i>Kontak</a></li>
                </ul>
            </div>
            
            <!-- Event Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-3">Info Event</h5>
                <ul class="list-unstyled footer-info">
                    <li class="mb-2">
                        <i class="fas fa-calendar text-primary me-2"></i>
                        12 Desember 2025
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-clock text-primary me-2"></i>
                        13:00 - 18:00 WIB
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                        Gedung Padepokan Mayang Sunda
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-ticket-alt text-primary me-2"></i>
                         Rp15.000
                    </li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-3">Hubungi Kami</h5>
                <ul class="list-unstyled footer-contact">
                    <li class="mb-2">
                        <i class="fas fa-envelope text-primary me-2"></i>
                        Studentculturalday@utb.ac.id
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone text-primary me-2"></i>
                        +62 812 2496 2924
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-mobile-alt text-primary me-2"></i>
                        +62 857 9571 9894
                    </li>
                </ul>
                <a href="register.php" class="btn btn-primary btn-sm mt-2">
                    <i class="fas fa-user-plus me-1"></i>Daftar Sekarang
                </a>
            </div>
        </div>
        
        <!-- Copyright -->
        <hr class="my-4 bg-secondary">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Student Cultural Day - Universitas Teknologi Bandung</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0">Made with <i class="fas fa-heart text-danger"></i> by Muhamad Ilham Syihabudin</p>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button id="backToTop" class="btn btn-primary btn-floating" title="Kembali ke atas">
    <i class="fas fa-arrow-up"></i>
</button>