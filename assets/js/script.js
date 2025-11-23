/**
 * script.js - File JavaScript utama untuk interaktivitas website
 * Berisi fungsi-fungsi untuk animasi, smooth scroll, dan interaksi user
 */

// ========== DOCUMENT READY ==========
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi semua fungsi
    initBackToTop();
    initSmoothScroll();
    initNavbarScroll();
    initAnimations();
});

// ========== BACK TO TOP BUTTON ==========
/**
 * Fungsi untuk menampilkan dan menghandle tombol back to top
 */
function initBackToTop() {
    const backToTopBtn = document.getElementById('backToTop');
    
    if (backToTopBtn) {
        // Tampilkan tombol saat scroll ke bawah
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.display = 'flex';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });
        
        // Handle klik tombol
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// ========== SMOOTH SCROLL ==========
/**
 * Fungsi untuk smooth scrolling pada anchor links
 */
function initSmoothScroll() {
    // Ambil semua link dengan anchor (#)
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Skip jika href hanya # atau untuk modal
            if (href === '#' || this.hasAttribute('data-bs-toggle')) {
                return;
            }
            
            e.preventDefault();
            
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// ========== NAVBAR SCROLL EFFECT ==========
/**
 * Fungsi untuk menambahkan efek pada navbar saat scroll
 */
function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 50) {
                navbar.style.boxShadow = '0 5px 20px rgba(0,0,0,0.2)';
            } else {
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });
    }
}

// ========== SCROLL ANIMATIONS ==========
/**
 * Fungsi untuk animasi elemen saat scroll
 */
function initAnimations() {
    // Observasi elemen yang masuk viewport
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Animasi untuk cards dan sections
    const animatedElements = document.querySelectorAll('.card, .program-card, .highlight-card');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
}

// ========== FORM VALIDATION HELPER ==========
/**
 * Fungsi untuk validasi form tambahan (jika diperlukan)
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[0-9]{10,13}$/;
    return re.test(phone.replace(/\s/g, ''));
}

// ========== LOADING OVERLAY ==========
/**
 * Fungsi untuk menampilkan loading overlay saat submit form
 */
function showLoading() {
    const overlay = document.createElement('div');
    overlay.id = 'loadingOverlay';
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    
    overlay.innerHTML = `
        <div style="text-align: center; color: white;">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Memproses data...</p>
        </div>
    `;
    
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.remove();
    }
}

// ========== ALERT AUTO HIDE ==========
/**
 * Fungsi untuk auto hide alert setelah beberapa detik
 */
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // 5 detik
    });
}

// Jalankan auto hide alerts saat halaman dimuat
if (typeof bootstrap !== 'undefined') {
    window.addEventListener('load', autoHideAlerts);
}

// ========== IMAGE LAZY LOADING ==========
/**
 * Fungsi untuk lazy loading gambar (native browser support)
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// ========== PREVENT DOUBLE SUBMIT ==========
/**
 * Fungsi untuk mencegah double submit pada form
 */
function preventDoubleSubmit() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
                
                // Enable kembali setelah 3 detik (fallback)
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.dataset.originalText || 'Submit';
                }, 3000);
            }
        });
    });
}

// Jalankan prevent double submit
window.addEventListener('load', preventDoubleSubmit);

// ========== UTILITY FUNCTIONS ==========

/**
 * Format angka dengan ribuan separator
 */
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

/**
 * Format tanggal ke format Indonesia
 */
function formatDateID(date) {
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const d = new Date(date);
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

/**
 * Scroll ke elemen tertentu dengan offset
 */
function scrollToElement(element, offset = 80) {
    const elementPosition = element.getBoundingClientRect().top;
    const offsetPosition = elementPosition + window.pageYOffset - offset;
    
    window.scrollTo({
        top: offsetPosition,
        behavior: 'smooth'
    });
}

// Tambahkan di assets/js/script.js
document.addEventListener('DOMContentLoaded', function() {
    // Lazy loading images
    const images = document.querySelectorAll('.gallery-card img');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                // Set src dari data-src
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                }
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
});

// ========== CONSOLE LOG INFO ==========
console.log('%c Student Cultural Day 2025 ', 'background: #e74c3c; color: white; font-size: 20px; padding: 10px;');
console.log('%c Website developed by UTB Students ', 'background: #3498db; color: white; font-size: 14px; padding: 5px;');