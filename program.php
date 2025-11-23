<?php
// program.php - Halaman daftar program dan acara
// Menampilkan detail semua program yang ada dalam Student Cultural Day
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Acara - Student Cultural Day</title>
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
            <h1 class="text-center">Program & Acara</h1>
            <p class="text-center">Jelajahi Berbagai Program Menarik di Student Cultural Day 2025</p>
        </div>
    </section>

    <!-- Program Categories -->
    <section class="program-section py-5">
        <div class="container">
            <!-- Filter Buttons -->
            <div class="text-center mb-5">
                <button class="btn btn-outline-primary filter-btn active" onclick="filterPrograms('all')">Semua</button>
                <button class="btn btn-outline-primary filter-btn" onclick="filterPrograms('music')">Musik</button>
                <button class="btn btn-outline-primary filter-btn" onclick="filterPrograms('dance')">Tari</button>
                <button class="btn btn-outline-primary filter-btn" onclick="filterPrograms('theater')">Teater</button>
                <button class="btn btn-outline-primary filter-btn" onclick="filterPrograms('art')">Seni Rupa</button>
            </div>

            <!-- Program Cards -->
            <div class="row g-4" id="programContainer">
                <!-- Music Programs -->
                <div class="col-md-6 col-lg-4 program-item" data-category="music">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-angklung.jpg" class="card-img-top" alt="Angklung" onerror="this.src='https://via.placeholder.com/400x250?text=Angklung+Performance'">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">Musik</span>
                            <h3 class="card-title">Orkestra Angklung</h3>
                            <p class="card-text">Penampilan orkestra angklung dengan alunan musik tradisional Sunda yang memukau.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 09:00 - 10:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Panggung Utama</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="music">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-gamelan.jpeg" class="card-img-top" alt="Gamelan" onerror="this.src='https://via.placeholder.com/400x250?text=Gamelan+Performance'">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">Musik</span>
                            <h3 class="card-title">Gamelan Jawa</h3>
                            <p class="card-text">Pertunjukan gamelan Jawa dengan iringan tembang klasik yang syahdu.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 10:00 - 11:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Panggung Utama</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="music">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-sasando.jpeg" class="card-img-top" alt="Sasando" onerror="this.src='https://via.placeholder.com/400x250?text=Sasando+Performance'">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">Musik</span>
                            <h3 class="card-title">Musik Sasando</h3>
                            <p class="card-text">Petikan merdu alat musik khas NTT yang memanjakan telinga.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 11:00 - 12:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Hall B</p>
                        </div>
                    </div>
                </div>

                <!-- Dance Programs -->
                <div class="col-md-6 col-lg-4 program-item" data-category="dance">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-saman.jpeg" class="card-img-top" alt="Tari Saman" onerror="this.src='https://via.placeholder.com/400x250?text=Tari+Saman'">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">Tari</span>
                            <h3 class="card-title">Tari Saman</h3>
                            <p class="card-text">Tari tradisional Aceh dengan gerakan kompak yang energik dan memukau.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 13:00 - 13:30 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Panggung Utama</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="dance">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-pendet.jpeg" class="card-img-top" alt="Tari Pendet" onerror="this.src='https://via.placeholder.com/400x250?text=Tari+Pendet'">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">Tari</span>
                            <h3 class="card-title">Tari Pendet</h3>
                            <p class="card-text">Tari penyambutan khas Bali dengan gerakan lemah gemulai yang anggun.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 13:30 - 14:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Panggung Utama</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="dance">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-jaipong.jpeg" class="card-img-top" alt="Tari Jaipong" onerror="this.src='https://via.placeholder.com/400x250?text=Tari+Jaipong'">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">Tari</span>
                            <h3 class="card-title">Tari Jaipong</h3>
                            <p class="card-text">Tari pergaulan Sunda yang dinamis dan penuh ekspresi.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 14:00 - 14:30 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Panggung Utama</p>
                        </div>
                    </div>
                </div>

                <!-- Theater Programs -->
                <div class="col-md-6 col-lg-4 program-item" data-category="theater">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-wayang.jpeg" class="card-img-top" alt="Wayang" onerror="this.src='https://via.placeholder.com/400x250?text=Wayang+Kulit'">
                        <div class="card-body">
                            <span class="badge bg-warning mb-2">Teater</span>
                            <h3 class="card-title">Wayang Kulit</h3>
                            <p class="card-text">Pertunjukan wayang kulit dengan lakon Mahabharata yang legendaris.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 15:00 - 16:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Hall A</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="theater">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-lenong.jpeg" class="card-img-top" alt="Lenong" onerror="this.src='https://via.placeholder.com/400x250?text=Lenong+Betawi'">
                        <div class="card-body">
                            <span class="badge bg-warning mb-2">Teater</span>
                            <h3 class="card-title">Lenong Betawi</h3>
                            <p class="card-text">Teater tradisional Betawi yang kocak dan menghibur.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 16:00 - 17:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Hall B</p>
                        </div>
                    </div>
                </div>

                <!-- Art Programs -->
                <div class="col-md-6 col-lg-4 program-item" data-category="art">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-batik.jpeg" class="card-img-top" alt="Batik Workshop" onerror="this.src='https://via.placeholder.com/400x250?text=Batik+Workshop'">
                        <div class="card-body">
                            <span class="badge bg-danger mb-2">Seni Rupa</span>
                            <h3 class="card-title">Workshop Batik</h3>
                            <p class="card-text">Belajar membuat batik dengan teknik canting dan cap bersama seniman.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 13:00 - 15:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Ruang Workshop</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="art">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-lukisan.jpeg" class="card-img-top" alt="Pameran Lukisan" onerror="this.src='https://via.placeholder.com/400x250?text=Pameran+Lukisan'">
                        <div class="card-body">
                            <span class="badge bg-danger mb-2">Seni Rupa</span>
                            <h3 class="card-title">Pameran Lukisan</h3>
                            <p class="card-text">Galeri seni lukisan kontemporer dengan tema budaya Nusantara.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 08:00 - 18:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Galeri Seni</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 program-item" data-category="art">
                    <div class="card program-card h-100">
                        <img src="assets/images/program-kerajinan.jpeg" class="card-img-top" alt="Kerajinan" onerror="this.src='https://via.placeholder.com/400x250?text=Pameran+Kerajinan'">
                        <div class="card-body">
                            <span class="badge bg-danger mb-2">Seni Rupa</span>
                            <h3 class="card-title">Pameran Kerajinan</h3>
                            <p class="card-text">Berbagai kerajinan tangan dari seluruh Indonesia.</p>
                            <p class="text-muted"><i class="fas fa-clock"></i> 08:00 - 18:00 WIB</p>
                            <p class="text-muted"><i class="fas fa-map-marker-alt"></i> Lobby Utama</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-primary text-white text-center">
        <div class="container">
            <h2 class="mb-3">Tertarik Mengikuti Event Ini?</h2>
            <p class="lead mb-4">Daftarkan diri Anda sekarang dan jadilah bagian dari Student Cultural Day 2025!</p>
            <a href="register.php" class="btn btn-light btn-lg">Daftar Sekarang <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        // Fungsi untuk filter program berdasarkan kategori
        function filterPrograms(category) {
            // Ambil semua item program
            const items = document.querySelectorAll('.program-item');
            // Ambil semua tombol filter
            const buttons = document.querySelectorAll('.filter-btn');
            
            // Hapus class active dari semua tombol
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Tambahkan class active ke tombol yang diklik
            event.target.classList.add('active');
            
            // Filter item berdasarkan kategori
            items.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    // Tampilkan item
                    item.style.display = 'block';
                    // Tambahkan animasi fade in
                    item.style.animation = 'fadeIn 0.5s';
                } else {
                    // Sembunyikan item
                    item.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>