<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Cultural Day - UTB 2025</title>
    <!-- Link ke file CSS eksternal -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Bootstrap CSS untuk styling responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navbar / Menu navigasi -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section - Banner utama -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title animate-fade-in">Student Cultural Day 2025</h1>
            <p class="hero-subtitle animate-fade-in-delay">Merayakan Keberagaman Budaya Indonesia</p>
            <p class="hero-date animate-fade-in-delay-2">15 Desember 2025 | Universitas Teknologi Bandung</p>
            <div class="hero-buttons animate-fade-in-delay-3">
                <a href="register.php" class="btn btn-primary btn-lg me-3">Daftar Sekarang</a>
                <a href="about.php" class="btn btn-outline-light btn-lg">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- Countdown Timer Section -->
    <section class="countdown-section py-5">
        <div class="container">
            <h2 class="text-center mb-4">Hitung Mundur Event</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div id="countdown" class="countdown-timer">
                        <div class="countdown-item">
                            <span id="days" class="countdown-number">00</span>
                            <span class="countdown-label">Hari</span>
                        </div>
                        <div class="countdown-item">
                            <span id="hours" class="countdown-number">00</span>
                            <span class="countdown-label">Jam</span>
                        </div>
                        <div class="countdown-item">
                            <span id="minutes" class="countdown-number">00</span>
                            <span class="countdown-label">Menit</span>
                        </div>
                        <div class="countdown-item">
                            <span id="seconds" class="countdown-number">00</span>
                            <span class="countdown-label">Detik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Highlight Section -->
    <section class="highlight-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Highlight Acara</h2>
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-4">
                    <div class="card highlight-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-music highlight-icon"></i>
                            <h3 class="card-title">Penampilan Musik</h3>
                            <p class="card-text">Berbagai genre musik dari Sabang sampai Merauke akan menghibur Anda.</p>
                        </div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="col-md-4">
                    <div class="card highlight-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-masks-theater highlight-icon"></i>
                            <h3 class="card-title">Teater & Drama</h3>
                            <p class="card-text">Pertunjukan teater yang menyajikan kisah budaya Nusantara.</p>
                        </div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="col-md-4">
                    <div class="card highlight-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-palette highlight-icon"></i>
                            <h3 class="card-title">Pameran Seni</h3>
                            <p class="card-text">Galeri seni rupa dan kerajinan tangan karya mahasiswa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Info Section -->
    <section class="quick-info py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-4">Tentang Student Cultural Day</h2>
                    <p class="lead">Student Cultural Day adalah acara tahunan Universitas Teknologi Bandung yang menampilkan keberagaman budaya Indonesia melalui seni dan pertunjukan.</p>
                    <p>Acara ini melibatkan seluruh mahasiswa untuk menampilkan bakat mereka dalam musik, tari, teater, dan berbagai kesenian tradisional.</p>
                    <a href="about.php" class="btn btn-primary mt-3">Selengkapnya <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
                <div class="col-md-6">
                    <img src="assets/images/cultural-illustration.JPG" alt="Cultural Day" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400?text=Student+Cultural+Day'">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Link ke JavaScript eksternal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <!-- Script countdown timer -->
    <script>
        // Fungsi countdown timer untuk menghitung mundur waktu event
        function startCountdown() {
            // Tanggal event: 15 Desember 2025
            const eventDate = new Date("Dec 15, 2025 08:00:00").getTime();
            
            // Update setiap 1 detik
            const countdownInterval = setInterval(function() {
                const now = new Date().getTime();
                const distance = eventDate - now;
                
                // Kalkulasi waktu
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                // Tampilkan hasil di element HTML
                document.getElementById("days").innerText = days.toString().padStart(2, '0');
                document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
                document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
                document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');
                
                // Jika countdown selesai
                if (distance < 0) {
                    clearInterval(countdownInterval);
                    document.getElementById("countdown").innerHTML = "<h3 class='text-center'>Event Sedang Berlangsung!</h3>";
                }
            }, 1000);
        }
        
        // Jalankan countdown saat halaman dimuat
        startCountdown();
    </script>
</body>
</html>