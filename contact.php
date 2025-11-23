<?php
require_once 'config/database.php';
// contact.php - Halaman kontak dengan form
// Memproses form kontak dan menyimpan pesan ke database (opsional)
session_start();

// Variabel untuk pesan sukses/error
$message = '';
$messageType = '';

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $messageContent = htmlspecialchars(trim($_POST['message']));
    
    // Validasi data
    if (empty($name) || empty($email) || empty($subject) || empty($messageContent)) {
        $message = 'Mohon lengkapi semua field yang wajib diisi!';
        $messageType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Format email tidak valid!';
        $messageType = 'danger';
    } else {
        // Jika menggunakan database, simpan ke database
        // Contoh tanpa database - hanya tampilkan pesan sukses
        $message = 'Terima kasih ' . $name . '! Pesan Anda telah kami terima. Kami akan segera menghubungi Anda.';
        $messageType = 'success';
        
        // Reset form setelah sukses
        if ($messageType == 'success') {
            $_POST = array();
        }
        
        /* CONTOH DENGAN DATABASE PDO:*/
        try {
            // Koneksi database
            $pdo = new PDO("mysql:host=localhost;dbname=cultural_day", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Query insert
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $phone, $subject, $messageContent]);
            
            $message = 'Terima kasih! Pesan Anda telah kami terima.';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Terjadi kesalahan: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - Student Cultural Day</title>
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
            <h1 class="text-center">Hubungi Kami</h1>
            <p class="text-center">Ada Pertanyaan? Kami Siap Membantu Anda</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Information -->
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h3 class="mb-4">Informasi Kontak</h3>
                        
                        <div class="info-item mb-4">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h5>Alamat</h5>
                                <p>Gedung Padepokan Mayang Sunda<br>
                                Jl. Peta No.209, Suka Asih, <br>
                                Kec. Bojongloa Kaler,<br>
                                Kota Bandung, Jawa Barat</p>
                            </div>
                        </div>

                        <div class="info-item mb-4">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <h5>Telepon</h5>
                                <p>+62 812 2496 2924<br>
                                +62 857 9571 9894</p>
                            </div>
                        </div>

                        <div class="info-item mb-4">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h5>Email</h5>
                                <p>studentculturalday@utb.ac.id</p>
                            </div>
                        </div>

                        <div class="info-item mb-4">
                            <div class="info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="info-content">
                                <h5>Waktu</h5>
                                <p>Rabu: 08:00 - 18:00 WIB</p>
                            </div>
                        </div>

                        <div class="social-media mt-4">
                            <h5>Ikuti Kami</h5>
                            <div class="social-icons">
                                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-form-wrapper">
                        <h3 class="mb-4">Kirim Pesan</h3>
                        
                        <!-- Tampilkan pesan sukses/error -->
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="contactForm" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <!-- Nama -->
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" required>
                                    <div class="invalid-feedback">
                                        Mohon masukkan nama Anda.
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
                                    <div class="invalid-feedback">
                                        Mohon masukkan email yang valid.
                                    </div>
                                </div>

                                <!-- Nomor Telepon -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
                                </div>

                                <!-- Subjek -->
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subjek <span class="text-danger">*</span></label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="">Pilih Subjek</option>
                                        <option value="Informasi Umum" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Informasi Umum') ? 'selected' : ''; ?>>Informasi Umum</option>
                                        <option value="Pendaftaran" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Pendaftaran') ? 'selected' : ''; ?>>Pendaftaran</option>
                                        <option value="Sponsorship" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Sponsorship') ? 'selected' : ''; ?>>Sponsorship</option>
                                        <option value="Media Partner" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Media Partner') ? 'selected' : ''; ?>>Media Partner</option>
                                        <option value="Lainnya" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Mohon pilih subjek.
                                    </div>
                                </div>

                                <!-- Pesan -->
                                <div class="col-12">
                                    <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="6" required><?php echo isset($_POST['message']) ? $_POST['message'] : ''; ?></textarea>
                                    <div class="invalid-feedback">
                                        Mohon masukkan pesan Anda.
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.8!2d107.6!3d-6.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTQnMDAuMCJTIDEwN8KwMzYnMDAuMCJF!5e0!3m2!1sen!2sid!4v1234567890" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        // Form validation Bootstrap
        (function() {
            'use strict';
            
            // Ambil semua form yang perlu validasi
            var forms = document.querySelectorAll('.needs-validation');
            
            // Loop dan cegah submit jika invalid
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        // Auto hide alert setelah 5 detik
        setTimeout(function() {
            var alert = document.querySelector('.alert');
            if (alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    </script>
</body>
</html>