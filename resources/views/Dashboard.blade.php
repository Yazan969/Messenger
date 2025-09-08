<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }

        .welcome-message {
            color: #0d6efd;
            margin-bottom: 1.5rem;
        }

        .card-feature {
            transition: transform 0.3s;
            cursor: pointer;
        }

        .card-feature:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #0d6efd;
        }

        .auto-hide {
            animation: hideMessage 0.5s ease-in 7s forwards;
        }

        @keyframes hideMessage {
            to {
                opacity: 0;
                height: 0;
                padding: 0;
                margin: 0;
                overflow: hidden;
                transform: scale(0.9);
            }
        }

        .progress-timer{
            height: 5px;
            width: 100%;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
            margin: 1rem auto;
            max-width: 300px;
        }

        .progress-bar-timer{
            height: 100%;
            width: 100%;
            background: linear-gradient(90deg, #0d6efd, #198754);
            animation: progressAnimation 5s linear forwards;
        }

        @keyframes progressAnimation{
            0% {
                width: 100%;
            }
            100% {
                width: 0%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Aplikasi Saya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href=""><i class="fas fa-user"></i> Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Pengaturan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i>
                            Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container my-5">
        <div class="dashboard-container text-center mb-5 auto-hide">
            <h2 class="welcome-message">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="lead">Anda Berhasil Login!</p>
            <div class="progress-tamer">
                <div class="progress-bar-tamer"></div>
            </div>

        </div>


        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="card card-feature h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Analytics</h5>
                    <p>Lihat statistik aktivitas dan metrik performa Anda</p>
                    <a href="{{route ('statistics')}}" class="btn btn-outline-primary">Lihat</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card card-feature h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Manajemen Tim</h5>
                    <p>Kelola tim Anda dan kolaborasi antar anggota.</p>
                    <a href="#" class="btn btn-outline-primary">Lihat</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card card-feature h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Keamanan Data</h4>
                    <p>sistem enkripsi tingkat tinggi.</p>
                    <a href="#" class="btn btn-outline-primary">Lihat</a>
                </div>
            </div>


            <div class="col-md-4 mb-4">
                <div class="card card-feature h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5>Pesan</h5>
                    <p>Periksa kotak masuk dan kirim pesan baru</p>
                    <a href="{{route ('messages.index')}}" class="btn btn-outline-primary">Lihat</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card card-feature h-100 text-center p-4">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h5>Kalender</h5>
                    <p>Kelola jadwal dan acara mendatang Anda</p>
                    <a href="#" class="btn btn-outline-primary">Lihat</a>
                </div>
            </div>
        </div>


        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-history"></i> Aktivitas Terkini</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-check-circle text-success me-2"></i> Login berhasil</span>
                        <small class="text-muted">{{ now()->format('M j, Y \a\t g:i A') }}</small>
                        
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-file-upload text-info me-2"></i> Dokumen baru diunggah</span>
                        <small class="text-muted">2 jam yang lalu</small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-user-plus text-warning me-2"></i> Koneksi baru ditambahkan</span>
                        <small class="text-muted">1 hari yang lalu</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Aplikasi Saya. Semua hak dilindungi.</p>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
