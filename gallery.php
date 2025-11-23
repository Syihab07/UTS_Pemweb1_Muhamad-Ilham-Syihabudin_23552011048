<?php
// gallery.php - Halaman galeri foto
// Menampilkan koleksi foto dari event-event sebelumnya
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - Student Cultural Day</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="text-center">Galeri Foto</h1>
            <p class="text-center">Dokumentasi Momen Terbaik Student Cultural Day</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section py-5">
        <div class="container">
            <!-- Gallery Filter -->
            <div class="text-center mb-4">
                <button class="btn btn-outline-primary gallery-filter active" onclick="filterGallery('all')">Semua</button>
                <button class="btn btn-outline-primary gallery-filter" onclick="filterGallery('2024')">2024</button>
                <button class="btn btn-outline-primary gallery-filter" onclick="filterGallery('2023')">2023</button>
                <button class="btn btn-outline-primary gallery-filter" onclick="filterGallery('2022')">2022</button>
            </div>

        <!-- Gallery Grid - Card Only -->
        <div class="row g-4" id="galleryContainer">
            <!-- 2024 Photos -->
            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2024">
                <div class="gallery-card-info" onclick="openModal('assets/images/saman.jpg', 'Tari Saman 2024')">
                    <div class="card-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h5 class="card-title">Tari Saman 2024</h5>
                    <p class="card-description">Penampilan Tari Saman yang memukau di Cultural Day 2024</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2024">
                <div class="gallery-card-info" onclick="openModal('assets/images/orkestra-angklung.jpg', 'Angklung Orchestra 2024')">
                    <div class="card-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    <h5 class="card-title">Angklung Orchestra 2024</h5>
                    <p class="card-description">Orkestra angklung dengan 50 pemain mahasiswa</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2024">
                <div class="gallery-card-info" onclick="openModal('assets/images/wayang-kulit.jpeg', 'Wayang Kulit 2024')">
                    <div class="card-icon">
                        <i class="fas fa-theater-masks"></i>
                    </div>
                    <h5 class="card-title">Wayang Kulit 2024</h5>
                    <p class="card-description">Pertunjukan wayang kulit dengan lakon Mahabharata</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2024">
                <div class="gallery-card-info" onclick="openModal('assets/images/program-batik.jpeg', 'Batik Workshop 2024')">
                    <div class="card-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h5 class="card-title">Batik Workshop 2024</h5>
                    <p class="card-description">Workshop membuat batik dengan teknik canting</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <!-- 2023 Photos -->
            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2023">
                <div class="gallery-card-info" onclick="openModal('assets/images/program-gamelan.jpeg', 'Gamelan 2023')">
                    <div class="card-icon">
                        <i class="fas fa-drum"></i>
                    </div>
                    <h5 class="card-title">Gamelan 2023</h5>
                    <p class="card-description">Gamelan Jawa dengan iringan tembang klasik</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2023">
                <div class="gallery-card-info" onclick="openModal('assets/images/program-pendet.jpeg', 'Tari Pendet 2023')">
                    <div class="card-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h5 class="card-title">Tari Pendet 2023</h5>
                    <p class="card-description">Tari penyambutan khas Bali yang anggun</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2023">
                <div class="gallery-card-info" onclick="openModal('assets/images/program-lukisan.jpeg', 'Pameran Seni 2023')">
                    <div class="card-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h5 class="card-title">Pameran Seni 2023</h5>
                    <p class="card-description">Galeri seni rupa karya mahasiswa</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <!-- 2022 Photos -->
            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2022">
                <div class="gallery-card-info" onclick="openModal('assets/images/program-jaipong.jpeg', 'Tari Jaipong 2022')">
                    <div class="card-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                    <h5 class="card-title">Tari Jaipong 2022</h5>
                    <p class="card-description">Tari pergaulan Sunda yang dinamis</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2022">
                <div class="gallery-card-info" onclick="openModal('assets/images/program-sasando.jpeg', 'Musik Tradisional 2022')">
                    <div class="card-icon">
                        <i class="fas fa-guitar"></i>
                    </div>
                    <h5 class="card-title">Musik Tradisional 2022</h5>
                    <p class="card-description">Kolaborasi musik daerah dari berbagai provinsi</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2022">
                <div class="gallery-card-info" onclick="openModal('assets/images/opening-ceremony.jpg', 'Opening Ceremony 2022')">
                    <div class="card-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h5 class="card-title">Opening Ceremony 2022</h5>
                    <p class="card-description">Pembukaan Cultural Day 2022 yang meriah</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2022">
                <div class="gallery-card-info" onclick="openModal('assets/images/kuliner.jpg', 'Kuliner Nusantara 2022')">
                    <div class="card-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h5 class="card-title">Kuliner Nusantara 2022</h5>
                    <p class="card-description">Bazar kuliner tradisional dari berbagai daerah</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 gallery-item" data-year="2022">
                <div class="gallery-card-info" onclick="openModal('assets/images/closing-performance.jpg', 'Closing Performance 2022')">
                    <div class="card-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h5 class="card-title">Closing Performance 2022</h5>
                    <p class="card-description">Penutupan dengan kolaborasi semua penampil</p>
                    <div class="card-action">
                        <i class="fas fa-search-plus me-2"></i>
                        <span>Lihat Foto</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal for Image Preview -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="modalTitle">Image Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Preview" class="img-fluid w-100">
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
// Filter gallery berdasarkan tahun
function filterGallery(year) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.gallery-filter');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter items dengan animasi
    items.forEach(item => {
        if (year === 'all' || item.dataset.year === year) {
            item.style.display = 'block';
            item.style.animation = 'fadeInUp 0.6s ease';
        } else {
            item.style.display = 'none';
        }
    });
}

// Open modal dengan gambar
function openModal(imageSrc, imageTitle) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('modalTitle').textContent = imageTitle;
    
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}

        // Fungsi untuk membuka modal preview gambar
        function openModal(imageSrc, imageTitle) {
            // Set gambar dan judul di modal
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalTitle').textContent = imageTitle;
            
            // Tampilkan modal menggunakan Bootstrap
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
        }
    </script>
</body>
</html>