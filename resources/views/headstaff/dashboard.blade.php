<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Head Staff</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #42D4B4;
            --primary-dark: #2AB899;
            --secondary: #34C3A3;
            --accent: #5BE0C7;
            --light-bg: #E8F8F5;
            --lightest-bg: #F0F9F6;
            --dark-text: #2C3E50;
            --gray-text: #7F8C8D;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--lightest-bg);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: var(--primary) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 15px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark-text);
            margin: 0;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #E8F8F5;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(66, 212, 180, 0.12);
            border-color: var(--primary);
        }

        .stat-card-icon {
            font-size: 1.8rem;
            margin-bottom: 10px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .stat-card-icon.primary {
            background-color: rgba(66, 212, 180, 0.1);
            color: var(--primary);
        }

        .stat-card-icon.secondary {
            background-color: rgba(52, 195, 163, 0.1);
            color: var(--secondary);
        }

        .stat-card-value {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--dark-text);
            margin: 6px 0;
        }

        .stat-card-label {
            font-size: 0.85rem;
            color: var(--gray-text);
            margin: 0;
        }

        /* Chart Container */
        .chart-card {
            background: white;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #E8F8F5;
            margin-bottom: 18px;
        }

        .chart-card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-card-title i {
            color: var(--primary);
            font-size: 0.9rem;
        }

        .chart-wrapper {
            position: relative;
            height: 220px;
        }

        canvas {
            max-height: 220px !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container-custom {
                padding: 15px 10px;
            }

            .page-header h1 {
                font-size: 1.3rem;
            }

            .chart-wrapper {
                height: 200px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <i class="fas fa-chart-line me-2"></i>Dashboard Head Staff
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('headstaff.manage') }}">
                            <i class="fas fa-users me-1"></i>Kelola Akun
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link" style="color: white; text-decoration: none;">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-custom">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-tachometer-alt me-2" style="color: var(--primary);"></i>Dashboard Statistik</h1>
        </div>

        <!-- Stats Cards Row -->
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-card-icon primary">
                        <i class="fas fa-file-alt fa-lg"></i>
                    </div>
                    <div class="stat-card-value">{{ $totalReports }}</div>
                    <p class="stat-card-label">Total Pengaduan</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-card-icon secondary">
                        <i class="fas fa-comment-dots fa-lg"></i>
                    </div>
                    <div class="stat-card-value">{{ $totalResponses }}</div>
                    <p class="stat-card-label">Total Tanggapan</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-card-icon primary">
                        <i class="fas fa-chart-pie fa-lg"></i>
                    </div>
                    <div class="stat-card-value">
                        @if($totalReports > 0)
                            {{ round(($totalResponses / $totalReports) * 100) }}%
                        @else
                            0%
                        @endif
                    </div>
                    <p class="stat-card-label">Tingkat Respons</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-card-icon secondary">
                        <i class="fas fa-map-marker-alt fa-lg"></i>
                    </div>
                    <div class="stat-card-value">{{ count($reportsByProvince) }}</div>
                    <p class="stat-card-label">Provinsi Aktif</p>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-3 mt-2">
            <!-- Chart 1: Bar Chart - Pengaduan per Provinsi -->
            <div class="col-lg-7">
                <div class="chart-card">
                    <h5 class="chart-card-title">
                        <i class="fas fa-chart-bar"></i>Pengaduan Berdasarkan Provinsi
                    </h5>
                    <div class="chart-wrapper">
                        <canvas id="provinceChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Doughnut Chart - Top 5 Provinsi -->
            <div class="col-lg-5">
                <div class="chart-card">
                    <h5 class="chart-card-title">
                        <i class="fas fa-chart-pie"></i>Top 5 Provinsi
                    </h5>
                    <div class="chart-wrapper">
                        <canvas id="topProvinceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart 3: Tanggapan per Provinsi -->
        <div class="row g-3">
            <div class="col-12">
                <div class="chart-card">
                    <h5 class="chart-card-title">
                        <i class="fas fa-comments"></i>Tanggapan Berdasarkan Provinsi
                    </h5>
                    <div class="chart-wrapper" style="height: 220px;">
                        <canvas id="responsesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Debug: Log raw data from server
        console.log('=== Dashboard Data Debug ===');
        console.log('Reports by Province:', @json($reportsByProvince));
        console.log('Responses by Province:', @json($responsesByProvince));
        console.log('Total Reports:', @json($totalReports));
        console.log('Total Responses:', @json($totalResponses));
        
        const reportsByProvince = @json($reportsByProvince);
        const responsesByProvince = @json($responsesByProvince);
    
        // Prepare data for charts
        const provinces = reportsByProvince.map(item => item.province || 'Unknown');
        const reportCounts = reportsByProvince.map(item => item.total);

        console.log('Provinces:', provinces);
        console.log('Report Counts:', reportCounts);

        // Top 5 provinces
        const topProvinces = provinces.slice(0, 5);
        const topReportCounts = reportCounts.slice(0, 5);

        // Response data
        const responseProvinces = responsesByProvince.map(item => item.province || 'Unknown');
        const responseCounts = responsesByProvince.map(item => item.total);

        // Color palette
        const colors = [
            '#42D4B4', '#34C3A3', '#2AB899', '#5BE0C7', '#1d9d8f',
            '#43e97b', '#fa709a', '#fee140', '#30cfd0', '#c471ed'
        ];

        // Chart 1: Bar Chart - All Provinces
        const ctx1 = document.getElementById('provinceChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: provinces,
                datasets: [{
                    label: 'Jumlah Pengaduan',
                    data: reportCounts,
                    backgroundColor: 'rgba(66, 212, 180, 0.85)',
                    borderColor: 'rgba(66, 212, 180, 1)',
                    borderWidth: 0,
                    borderRadius: 6,
                    tension: 0.4
                }]
            },
            options: {
                indexAxis: 'x',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleFont: {size: 13, weight: 'bold'},
                        bodyFont: {size: 12},
                        borderRadius: 6
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.04)',
                            drawBorder: false
                        },
                        ticks: {
                            font: {size: 11},
                            color: '#7F8C8D'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {size: 10},
                            maxRotation: 45,
                            minRotation: 0,
                            color: '#7F8C8D'
                        }
                    }
                }
            }
        });

        // Chart 2: Pie Chart - Top 5 Provinces
        const ctx2 = document.getElementById('topProvinceChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: topProvinces,
                datasets: [{
                    data: topReportCounts,
                    backgroundColor: colors.slice(0, topProvinces.length),
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 12,
                            font: {size: 11},
                            color: '#7F8C8D',
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleFont: {size: 13},
                        bodyFont: {size: 12},
                        borderRadius: 6
                    }
                }
            }
        });

        // Chart 3: Horizontal Bar Chart - Responses by Province
        const ctx3 = document.getElementById('responsesChart').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: responseProvinces,
                datasets: [{
                    label: 'Jumlah Tanggapan',
                    data: responseCounts,
                    backgroundColor: 'rgba(52, 195, 163, 0.85)',
                    borderColor: 'rgba(52, 195, 163, 1)',
                    borderWidth: 0,
                    borderRadius: 6,
                    tension: 0.4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleFont: {size: 13, weight: 'bold'},
                        bodyFont: {size: 12},
                        borderRadius: 6
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.04)',
                            drawBorder: false
                        },
                        ticks: {
                            font: {size: 11},
                            color: '#7F8C8D'
                        }
                    },
                    y: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {size: 11},
                            color: '#7F8C8D'
                        }
                    }
                }
            }
        });
    </script>
    
</body>

</html>
