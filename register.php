<?php
require_once 'config/database.php';
// register.php - Halaman pendaftaran peserta
// Memproses form pendaftaran event
session_start();

$message = '';
$messageType = '';

// Proses form pendaftaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil dan sanitasi data
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $nim = htmlspecialchars(trim($_POST['nim']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $jurusan = htmlspecialchars(trim($_POST['jurusan']));
    $semester = htmlspecialchars(trim($_POST['semester']));
    $category = htmlspecialchars(trim($_POST['category']));
    
    // Validasi
    if (empty($fullname) || empty($nim) || empty($email) || empty($phone) || empty($jurusan) || empty($category)) {
        $message = 'Semua field wajib diisi!';
        $messageType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Format email tidak valid!';
        $messageType = 'danger';
    } else {
        // Sukses - dalam implementasi nyata simpan ke database
        $message = 'Pendaftaran berhasil! Kami akan mengirimkan konfirmasi ke email Anda.';
        $messageType = 'success';
        
        /* CONTOH DENGAN DATABASE:*/
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=cultural_day", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt = $pdo->prepare("INSERT INTO registrations (fullname, nim, email, phone, jurusan, semester, category, registered_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$fullname, $nim, $email, $phone, $jurusan, $semester, $category]);
            
            $message = 'Pendaftaran berhasil!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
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
    <title>Pendaftaran - Student Cultural Day</title>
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
            <h1 class="text-center">Pendaftaran Peserta</h1>
            <p class="text-center">Daftarkan Diri Anda untuk Mengikuti Student Cultural Day 2025</p>
        </div>
    </section>

    <!-- Registration Section -->
    <section class="registration-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Info Box -->
                    <div class="alert alert-info mb-4">
                        <h5><i class="fas fa-info-circle"></i> Informasi Penting</h5>
                        <ul class="mb-0">
                            <li>Pendaftaran <strong>Rp15.000</strong> untuk seluruh mahasiswa UTB</li>
                            <li>Setiap peserta akan mendapatkan sertifikat kehadiran</li>
                            <li>Peserta bisa memilih kategori yang diminati</li>
                            <li>Kuota terbatas: <strong>500 peserta</strong></li>
                        </ul>
                    </div>

                    <!-- Alert Message -->
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Registration Form -->
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h3 class="mb-4">Form Pendaftaran</h3>
                            
                            <form method="POST" action="" class="needs-validation" novalidate>
                                <!-- Nama Lengkap -->
                                <div class="mb-3">
                                    <label for="fullname" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="fullname" name="fullname" 
                                           placeholder="Masukkan nama lengkap" required>
                                    <div class="invalid-feedback">Nama lengkap wajib diisi</div>
                                </div>

                                <!-- NIM -->
                                <div class="mb-3">
                                    <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nim" name="nim" 
                                           placeholder="Contoh: 2304010101" required>
                                    <div class="invalid-feedback">NIM wajib diisi</div>
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="nama@email.com" required>
                                    <div class="invalid-feedback">Email valid wajib diisi</div>
                                </div>

                                <!-- Nomor HP -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Nomor HP/WA <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           placeholder="08xxxxxxxxxx" required>
                                    <div class="invalid-feedback">Nomor HP wajib diisi</div>
                                </div>

                                <!-- Jurusan -->
                                <div class="mb-3">
                                    <label for="jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
                                    <select class="form-select" id="jurusan" name="jurusan" required>
                                        <option value="">Pilih Jurusan</option>
                                        <option value="Teknik Informatika">Teknik Informatika</option>
                                        <option value="Sistem Informasi">Sistem Informasi</option>
                                        <option value="Teknik Elektro">Teknik Elektro</option>
                                        <option value="Teknik Mesin">Teknik Mesin</option>
                                        <option value="Teknik Sipil">Teknik Sipil</option>
                                        <option value="Arsitektur">Arsitektur</option>
                                        <option value="Desain Komunikasi Visual">Desain Komunikasi Visual</option>
                                        <option value="Manajemen">Manajemen</option>
                                        <option value="Akuntansi">Akuntansi</option>
                                    </select>
                                    <div class="invalid-feedback">Pilih jurusan Anda</div>
                                </div>

                                <!-- Semester -->
                                <div class="mb-3">
                                    <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                                    <select class="form-select" id="semester" name="semester" required>
                                        <option value="">Pilih Semester</option>
                                        <option value="1">Semester 1</option>
                                        <option value="2">Semester 2</option>
                                        <option value="3">Semester 3</option>
                                        <option value="4">Semester 4</option>
                                        <option value="5">Semester 5</option>
                                        <option value="6">Semester 6</option>
                                        <option value="7">Semester 7</option>
                                        <option value="8">Semester 8</option>
                                    </select>
                                    <div class="invalid-feedback">Pilih semester Anda</div>
                                </div>

                                <!-- Kategori Partisipasi -->
                                <div class="mb-3">
                                    <label class="form-label">Kategori Partisipasi <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="category" id="cat1" value="Peserta/Penonton" required>
                                        <label class="form-check-label" for="cat1">
                                            <strong>Peserta/Penonton</strong> - Menikmati seluruh pertunjukan
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="category" id="cat2" value="Penampil Musik" required>
                                        <label class="form-check-label" for="cat2">
                                            <strong>Penampil Musik</strong> - Tampil dalam pertunjukan musik
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="category" id="cat3" value="Penampil Tari" required>
                                        <label class="form-check-label" for="cat3">
                                            <strong>Penampil Tari</strong> - Tampil dalam pertunjukan tari
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="category" id="cat4" value="Penampil Teater" required>
                                        <label class="form-check-label" for="cat4">
                                            <strong>Penampil Teater</strong> - Tampil dalam pertunjukan teater
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="category" id="cat5" value="Peserta Workshop" required>
                                        <label class="form-check-label" for="cat5">
                                            <strong>Peserta Workshop</strong> - Mengikuti workshop seni
                                        </label>
                                    </div>
                                    <div class="invalid-feedback">Pilih kategori partisipasi</div>
                                </div>

                                <!-- Persetujuan -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreement" required>
                                        <label class="form-check-label" for="agreement">
                                            Saya setuju dengan <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">syarat dan ketentuan</a> yang berlaku <span class="text-danger">*</span>
                                        </label>
                                        <div class="invalid-feedback">Anda harus menyetujui syarat dan ketentuan</div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="termsModalLabel">
                    <i class="fas fa-file-contract me-2"></i>
                    Syarat dan Ketentuan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <h6 class="text-primary">Ketentuan Umum</h6>
                <ol>
                    <li>Peserta adalah mahasiswa aktif Universitas Teknologi Bandung</li>
                    <li>Pendaftaran dilakukan secara online melalui website resmi</li>
                    <li>Setiap peserta wajib mengikuti seluruh rangkaian acara</li>
                    <li>Peserta wajib mematuhi protokol kesehatan yang berlaku</li>
                    <li>Peserta bertanggung jawab atas barang bawaan pribadi</li>
                </ol>
                
                <h6 class="text-primary mt-4">Ketentuan Penampil</h6>
                <ol>
                    <li>Penampil wajib hadir di technical meeting yang dijadwalkan</li>
                    <li>Materi penampilan harus sesuai dengan tema budaya Indonesia</li>
                    <li>Penampil bertanggung jawab atas properti yang digunakan</li>
                    <li>Penampil wajib melakukan latihan minimal 2 kali sebelum hari H</li>
                    <li>Durasi penampilan maksimal 15 menit per grup</li>
                </ol>
                
                <h6 class="text-primary mt-4">Ketentuan Workshop</h6>
                <ol>
                    <li>Peserta workshop wajib hadir tepat waktu</li>
                    <li>Alat dan bahan sudah disediakan oleh panitia</li>
                    <li>Hasil karya workshop menjadi milik peserta</li>
                    <li>Peserta bertanggung jawab menjaga kebersihan area workshop</li>
                </ol>
                
                <h6 class="text-primary mt-4">Hak Peserta</h6>
                <ul>
                    <li>Mendapatkan sertifikat kehadiran</li>
                    <li>Menikmati seluruh rangkaian acara secara gratis</li>
                    <li>Mendapatkan konsumsi (snack & makan siang)</li>
                    <li>Mengikuti semua workshop yang tersedia</li>
                    <li>Mendapatkan dokumentasi foto resmi</li>
                </ul>
                
                <h6 class="text-primary mt-4">Lain-lain</h6>
                <p>Panitia berhak:</p>
                <ul>
                    <li>Menolak pendaftaran yang tidak memenuhi syarat</li>
                    <li>Melakukan perubahan jadwal jika diperlukan</li>
                    <li>Menggunakan foto dan video untuk keperluan dokumentasi dan promosi</li>
                    <li>Membatalkan acara karena force majeure</li>
                </ul>
                
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Penting:</strong> Dengan mendaftar, Anda dianggap telah membaca dan menyetujui seluruh syarat dan ketentuan yang berlaku.
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        // Bootstrap form validation
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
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
    </script>
</body>
</html>