<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Tamu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #f8f9fa;
            --text-color: #212529;
            --card-bg: #ffffff;
            --navbar-bg: #ffffff;
            --navbar-text: #212529;
            --footer-bg: #212529;
            --footer-text: #f8f9fa;
            --hero-bg: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            --feature-icon: #0d6efd;
            --card-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            --border-color: #dee2e6;
        }

        .dark-mode {
            --bg-color: #121212;
            --text-color: #f8f9fa;
            --card-bg: #1e1e1e;
            --navbar-bg: #1a1a1a;
            --navbar-text: #f8f9fa;
            --footer-bg: #1a1a1a;
            --footer-text: #f8f9fa;
            --hero-bg: linear-gradient(135deg, #0a58ca 0%, #084298 100%);
            --feature-icon: #4dabf7;
            --card-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.3);
            --border-color: #444;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .navbar {
            background-color: var(--navbar-bg) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
            transition: all 0.3s ease;
        }

        .navbar-brand, .nav-link {
            color: var(--navbar-text) !important;
        }

        .nav-link:hover {
            color: #0d6efd !important;
        }

        .hero-section {
            background: var(--hero-bg);
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
            border-radius: 0 0 10px 10px;
        }

        .feature-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            height: 100%;
            background-color: var(--card-bg);
            color: var(--text-color);
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--feature-icon);
        }

        .btn-cta {
            padding: 0.75rem 2rem;
            font-weight: 600;
        }

        .card {
            background-color: var(--card-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        .bg-light {
            background-color: var(--card-bg) !important;
            color: var(--text-color);
        }

        footer {
            background-color: var(--footer-bg) !important;
            color: var(--footer-text) !important;
        }

        /* Toggle Switch */
        .theme-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
            margin-left: 15px;
        }

        .theme-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #0d6efd;
        }

        input:checked + .slider:before {
            transform: translateX(30px);
        }

        .slider-icons {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 8px;
            pointer-events: none;
        }

        .slider-icons i {
            font-size: 14px;
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Aplikasi Saya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-home"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-info-circle"></i> Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-envelope"></i> Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('login.form') }}" class="nav-link"><i class="fas fa-sign-in-alt"></i>
                            Masuk</a>
                    </li>
                    <li class="nav-item d-flex align-items-center">
                        <label class="theme-switch" for="theme-toggle">
                            <input type="checkbox" id="theme-toggle">
                            <span class="slider"></span>
                            <div class="slider-icons">
                                <i class="fas fa-sun"></i>
                                <i class="fas fa-moon"></i>
                            </div>
                        </label>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di Aplikasi Kami</h1>
            <p class="lead mb-5">Solusi terbaik untuk kebutuhan bisnis Anda. Mulai sekarang dan rasakan kemudahannya.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register.form') }}" class="btn btn-light btn-cta">Daftar Sekarang</a>
                <a href="#features" class="btn btn-outline-light btn-cta">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>


    <div class="container" id="features">
        <h2 class="text-center mb-5">Fitur Unggulan Kami</h2>
        <div class="row g-4">


            <div class="col-md-4">
                <div class="card feature-card text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h4>Analytics Canggih</h4>
                    <p>Dapatkan wawasan mendalam tentang bisnis Anda dengan alat Analytics kami yang mudah digunakan.
                    </p>
                </div>
            </div>


            <div class="col-md-4">
                <div class="card feature-card text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Manajemen Tim</h4>
                    <p>Kelola tim Anda dengan lebih efisien dan tingkatkan kolaborasi antar anggota.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Keamanan Data</h4>
                    <p>Data Anda aman bersama kami dengan sistem enkripsi tingkat tinggi.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5 py-5">
        <h2 class="text-center mb-5">Apa Kata Mereka?</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" class="rounded-circle me-3"
                            width="60" alt="Testimonial 1">
                        <div>
                            <h5 class="mb-0">Sarah Wijaya</h5>
                            <small class="text-muted">CEO Perusahaan ABC</small>
                        </div>
                    </div>
                    <p>"Aplikasi ini telah mengubah cara kami bekerja. Sangat mudah digunakan dan fiturnya lengkap!"</p>
                    <div class="text-warning">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card p-4 h-100">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" class="rounded-circle me-3"
                            width="60" alt="Testimonial 2">
                        <div>
                            <h5 class="mb-0">Budi Santoso</h5>
                            <small class="text-muted">Manajer PT XYZ</small>
                        </div>
                    </div>
                    <p>"Dengan aplikasi ini, produktivitas tim kami meningkat hingga 40%. Sangat direkomendasikan!"</p>
                    <div class="text-warning">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-4">Siap Memulai?</h2>
            <p class="lead mb-4">Bergabunglah dengan ribuan pengguna yang telah merasakan manfaat aplikasi kami.</p>
            <a href="{{ route('register.form') }}" class="btn btn-primary btn-lg btn-cta">Daftar Gratis Sekarang</a>
        </div>
    </div>

    <footer class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Tentang Kami</h5>
                    <p>Aplikasi Kami menyediakan solusi terbaik untuk kebutuhan bisnis Anda dengan teknologi terkini.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Beranda</a></li>
                        <li><a href="#" class="text-white">Fitur</a></li>
                        <li><a href="#" class="text-white">Harga</a></li>
                        <li><a href="#" class="text-white">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> info@aplikasikami.com</li>
                        <li><i class="fas fa-phone me-2"></i> (021) 1234-5678</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Aplikasi Kami. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Fungsi untuk toggle mode gelap/terang
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('theme-toggle');
            const body = document.body;
            
            // Cek preferensi pengguna dari localStorage
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                body.classList.add('dark-mode');
                themeToggle.checked = true;
            }
            
            // Event listener untuk toggle switch
            themeToggle.addEventListener('change', function() {
                if (this.checked) {
                    // Mode gelap
                    body.classList.add('dark-mode');
                    localStorage.setItem('theme', 'dark');
                } else {
                    // Mode terang
                    body.classList.remove('dark-mode');
                    localStorage.setItem('theme', 'light');
                }
            });
        });
    </script>
</body>

</html>