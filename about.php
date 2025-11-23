<?php
// about.php - Halaman tentang Student Cultural Day
// Menampilkan informasi lengkap tentang event, jadwal, dan lokasi
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Student Cultural Day</title>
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
            <h1 class="text-center">Tentang Student Cultural Day</h1>
            <p class="text-center">Mengenal Lebih Dekat Acara Budaya Terbesar di UTB</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mb-4">
                    <h2 class="mb-4">Apa itu Student Cultural Day?</h2>
                    <p>Student Cultural Day adalah acara tahunan yang diselenggarakan oleh Universitas Teknologi Bandung sebagai wadah bagi mahasiswa untuk mengekspresikan dan merayakan keberagaman budaya Indonesia.</p>
                    <p>Melalui acara ini, mahasiswa dapat menampilkan berbagai kesenian tradisional seperti tari, musik, teater, dan pameran seni rupa yang mencerminkan kekayaan budaya Nusantara dari Sabang sampai Merauke.</p>
                    <p>Event ini tidak hanya menjadi ajang pertunjukan, tetapi juga menjadi sarana edukasi dan pelestarian budaya bagi generasi muda.</p>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/about-event.JPG" alt="About Event" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400?text=Cultural+Event'">
                </div>
            </div>

            <!-- Vision & Mission -->
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="vision-box p-4 h-100">
                        <i class="fas fa-eye fa-3x mb-3 text-primary"></i>
                        <h3>Visi</h3>
                        <p>Menjadi platform utama bagi mahasiswa untuk mengapresiasi, melestarikan, dan mengembangkan kebudayaan Indonesia di lingkungan kampus.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mission-box p-4 h-100">
                        <i class="fas fa-bullseye fa-3x mb-3 text-primary"></i>
                        <h3>Misi</h3>
                        <ul>
                            <li>Menampilkan keberagaman budaya Indonesia</li>
                            <li>Mengembangkan bakat seni mahasiswa</li>
                            <li>Mempererat persaudaraan antar mahasiswa</li>
                            <li>Melestarikan warisan budaya bangsa</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Event Schedule -->
            <div class="schedule-section mb-5">
                <h2 class="text-center mb-4">Jadwal Acara</h2>
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="schedule-item">
                                    <div class="schedule-time">12:00 - 13:30</div>
                                    <div class="schedule-detail">
                                        <h5><i class="fas fa-door-open"></i> Registrasi & Pembukaan</h5>
                                        <p>Registrasi peserta dan sambutan dari Rektor UTB</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="schedule-item">
                                    <div class="schedule-time">13:30 - 15:00</div>
                                    <div class="schedule-detail">
                                        <h5><i class="fas fa-music"></i> Sesi Opening Ceremony & Penampilan</h5>
                                        <p>Penampilan pembukaan acara dengan upacara adat dilanjut dengan penampilan UKM</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="schedule-item">
                                    <div class="schedule-time">15:00 - 15:30</div>
                                    <div class="schedule-detail">
                                        <h5><i class="fas fa-utensils"></i> Istirahat & Kuliner</h5>
                                        <p>Makan siang</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="schedule-item">
                                    <div class="schedule-time">15:30 - 17:00</div>
                                    <div class="schedule-detail">
                                        <h5><i class="fas fa-masks-theater"></i> Pertunjukan Teater, Band, Tari, dan Paduan Suara</h5>
                                        <p>Pementasan drama dan teater bertema budaya Nusantara</p>
                                    </div>
                                </div>
                                <hr>
                                <hr>
                                <div class="schedule-item">
                                    <div class="schedule-time">17:00 - 18:00</div>
                                    <div class="schedule-detail">
                                        <h5><i class="fas fa-trophy"></i> Acara Puncak & Penutupan</h5>
                                        <p>Penampilan puncak dan penutupan acara</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Venue Information -->
            <div class="venue-section">
                <h2 class="text-center mb-4">Lokasi & Venue</h2>
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="venue-info">
                            <h4><i class="fas fa-map-marker-alt text-danger"></i> Gedung Padepokan Mayang Sunda</h4>
                            <p><strong>Alamat:</strong> Jl. Peta No.209, Suka Asih, Kec. Bojongloa Kaler, Kota Bandung, Jawa Barat</p>
                            <p><strong>Tanggal:</strong> 12 Desember 2025</p>
                            <p><strong>Waktu:</strong> 08:00 - 18:00 WIB</p>
                            <p><strong>Kapasitas:</strong> 500 Peserta</p>
                            <a href="contact.php" class="btn btn-primary mt-3">Hubungi Kami</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!-- Google Maps Embed (contoh) -->
                        <div class="map-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.8!2d107.6!3d-6.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTQnMDAuMCJTIDEwN8KwMzYnMDAuMCJF!5e0!3m2!1sen!2sid!4v1234567890" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>