<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Real-time</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .stats-value {
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .auto-update-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.7rem;
        }
        
        .last-update {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: right;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-chart-line me-2"></i>Statistik Real-time
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-home me-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-history me-1"></i> Riwayat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-cog me-1"></i> Pengaturan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Statistik Real-time</h2>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoUpdateToggle" checked>
                        <label class="form-check-label" for="autoUpdateToggle">Auto Update</label>
                    </div>
                </div>
                <p class="text-muted">Statistik yang diperbarui secara real-time setiap 5 detik</p>
            </div>
        </div>

        <!-- Statistik Ringkas -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body position-relative">
                        <span class="badge bg-light text-dark auto-update-badge">Live</span>
                        <div class="stats-value" id="totalUsers">0</div>
                        <div class="stats-label">Total Pengguna</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body position-relative">
                        <span class="badge bg-light text-dark auto-update-badge">Live</span>
                        <div class="stats-value" id="totalOrders">0</div>
                        <div class="stats-label">Total Pesanan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body position-relative">
                        <span class="badge bg-light text-dark auto-update-badge">Live</span>
                        <div class="stats-value" id="activeUsers">0</div>
                        <div class="stats-label">Pengguna Aktif</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body position-relative">
                        <span class="badge bg-light text-dark auto-update-badge">Live</span>
                        <div class="stats-value" id="conversionRate">0%</div>
                        <div class="stats-label">Tingkat Konversi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Utama -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="chart-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Traffic Pengguna Real-time</h4>
                        <div>
                            <button class="btn btn-sm btn-outline-primary me-2" id="pauseBtn">
                                <i class="fas fa-pause"></i> Jeda
                            </button>
                            <button class="btn btn-sm btn-outline-success" id="resetZoomBtn">
                                <i class="fas fa-search-minus"></i> Reset Zoom
                            </button>
                        </div>
                    </div>
                    <canvas id="mainChart" height="100"></canvas>
                    <div class="last-update" id="lastUpdate">Terakhir update: -</div>
                </div>
            </div>
        </div>

        <!-- Grafik Tambahan -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="chart-container">
                    <h4 class="mb-3">Pendapatan per Jam</h4>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="chart-container">
                    <h4 class="mb-3">Status Pesanan</h4>
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
        // Variabel global untuk chart dan interval
        let mainChart, revenueChart, statusChart;
        let updateInterval;
        let isPaused = false;
        
        // Warna untuk chart
        const colors = {
            primary: 'rgba(13, 110, 253, 0.8)',
            success: 'rgba(25, 135, 84, 0.8)',
            danger: 'rgba(220, 53, 69, 0.8)',
            warning: 'rgba(255, 193, 7, 0.8)',
            info: 'rgba(13, 202, 240, 0.8)',
            lightPrimary: 'rgba(13, 110, 253, 0.2)',
            lightSuccess: 'rgba(25, 135, 84, 0.2)'
        };

        // Data awal
        let chartData = {
            labels: [],
            datasets: [
                {
                    label: 'Pengguna Online',
                    data: [],
                    borderColor: colors.primary,
                    backgroundColor: colors.lightPrimary,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Pesanan Baru',
                    data: [],
                    borderColor: colors.success,
                    backgroundColor: colors.lightSuccess,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }
            ]
        };

        // Fungsi untuk menghasilkan data acak (simulasi data real-time)
        function generateRandomData() {
            const now = new Date();
            const timeLabel = now.getHours() + ':' + now.getMinutes() + ':' + now.getSeconds();
            
            // Tambahkan label waktu jika belum ada atau setiap 5 detik
            if (chartData.labels.length === 0 || now.getSeconds() % 5 === 0) {
                chartData.labels.push(timeLabel);
                
                // Batasi jumlah data point yang ditampilkan
                if (chartData.labels.length > 15) {
                    chartData.labels.shift();
                    chartData.datasets[0].data.shift();
                    chartData.datasets[1].data.shift();
                }
            }
            
            // Tambahkan data acak
            chartData.datasets[0].data.push(Math.floor(Math.random() * 100) + 50);
            chartData.datasets[1].data.push(Math.floor(Math.random() * 20) + 5);
            
            return {
                users: Math.floor(Math.random() * 1000) + 500,
                orders: Math.floor(Math.random() * 500) + 100,
                activeUsers: Math.floor(Math.random() * 100) + 50,
                conversion: (Math.random() * 10 + 5).toFixed(1)
            };
        }

        // Fungsi untuk mengupdate chart
        function updateCharts() {
            if (isPaused) return;
            
            const newData = generateRandomData();
            const now = new Date();
            
            // Update statistik
            document.getElementById('totalUsers').textContent = newData.users.toLocaleString();
            document.getElementById('totalOrders').textContent = newData.orders.toLocaleString();
            document.getElementById('activeUsers').textContent = newData.activeUsers.toLocaleString();
            document.getElementById('conversionRate').textContent = newData.conversion + '%';
            
            // Update chart utama
            mainChart.update();
            
            // Update waktu terakhir update
            document.getElementById('lastUpdate').textContent = 
                `Terakhir update: ${now.toLocaleTimeString()}`;
        }

        // Inisialisasi chart utama
        function initMainChart() {
            const ctx = document.getElementById('mainChart').getContext('2d');
            mainChart = new Chart(ctx, {
                type: 'line',
                data: chartData,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Waktu'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah'
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'nearest'
                    },
                    animation: {
                        duration: 1000,
                        easing: 'linear'
                    }
                }
            });
        }

        // Inisialisasi chart pendapatan
        function initRevenueChart() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            revenueChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['00:00-04:00', '04:00-08:00', '08:00-12:00', '12:00-16:00', '16:00-20:00', '20:00-24:00'],
                    datasets: [{
                        label: 'Pendapatan (Juta Rupiah)',
                        data: [3.2, 5.7, 12.4, 8.6, 15.2, 7.8],
                        backgroundColor: colors.info,
                        borderColor: colors.primary,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Inisialisasi chart status
        function initStatusChart() {
            const ctx = document.getElementById('statusChart').getContext('2d');
            statusChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Selesai', 'Proses', 'Pending', 'Dibatalkan'],
                    datasets: [{
                        data: [65, 15, 12, 8],
                        backgroundColor: [
                            colors.success,
                            colors.info,
                            colors.warning,
                            colors.danger
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        }

        // Event listener untuk toggle auto update
        document.getElementById('autoUpdateToggle').addEventListener('change', function() {
            if (this.checked) {
                startAutoUpdate();
            } else {
                stopAutoUpdate();
            }
        });

        // Event listener untuk tombol jeda
        document.getElementById('pauseBtn').addEventListener('click', function() {
            isPaused = !isPaused;
            this.innerHTML = isPaused ? 
                '<i class="fas fa-play"></i> Lanjutkan' : 
                '<i class="fas fa-pause"></i> Jeda';
            this.classList.toggle('btn-outline-primary');
            this.classList.toggle('btn-outline-success');
        });

        // Event listener untuk tombol reset zoom
        document.getElementById('resetZoomBtn').addEventListener('click', function() {
            mainChart.resetZoom();
        });

        // Fungsi untuk memulai auto update
        function startAutoUpdate() {
            if (updateInterval) clearInterval(updateInterval);
            updateInterval = setInterval(updateCharts, 5000); // Update setiap 5 detik
            document.getElementById('autoUpdateToggle').checked = true;
        }

        // Fungsi untuk menghentikan auto update
        function stopAutoUpdate() {
            if (updateInterval) clearInterval(updateInterval);
            document.getElementById('autoUpdateToggle').checked = false;
        }

        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            initMainChart();
            initRevenueChart();
            initStatusChart();
            
            // Mulai dengan data awal
            updateCharts();
            
            // Mulai auto update
            startAutoUpdate();
            
            // Update data setiap 5 detik
            setInterval(updateCharts, 5000);
        });
    </script>
</body>
</html>