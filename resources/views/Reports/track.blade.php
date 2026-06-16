<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Progress Pengaduan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #42D4B4;
            --secondary-color: #2AB899;
            --accent-color: #5BE0C7;
            --light-bg: #E8F8F5;
            --lightest-bg: #F0F9F6;
            --success-color: #10b981;
            --text-gray: #6b7280;
            --dark-text: #2C3E50;
        }

        body {
            background-color: var(--lightest-bg);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Poppins', 'Segoe UI', Tahoma, sans-serif;
        }

        .navbar-custom {
            background: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .main-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            overflow: hidden;
            margin-bottom: 25px;
            border: 1px solid #E0E0E0;
        }

        .card-header-custom {
            background: var(--primary-color);
            color: white;
            padding: 25px;
            border: none;
        }

        .report-detail-section {
            background: white;
            padding: 25px;
        }

        .info-item {
            margin-bottom: 12px;
            padding: 15px;
            background: var(--light-bg);
            border-radius: 10px;
            border-left: 4px solid var(--primary-color);
        }

        .info-label {
            font-weight: 600;
            color: var(--dark-text);
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .info-value {
            color: var(--text-gray);
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-waiting {
            background: #fef3c7;
            color: #92400e;
        }

        .status-on-process {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-done {
            background: #d1fae5;
            color: #065f46;
        }

        .status-reject {
            background: #fee2e2;
            color: #991b1b;
        }

        .staff-info-card {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .staff-info-card i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .timeline {
            position: relative;
            padding: 0;
            list-style: none;
        }

        .timeline-item {
            position: relative;
            padding-left: 60px;
            padding-bottom: 35px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            z-index: 2;
            background: var(--success-color);
            color: white;
            box-shadow: 0 0 0 4px #e8f5e9;
        }

        .timeline-line {
            position: absolute;
            left: 19px;
            top: 40px;
            width: 2px;
            height: calc(100% - 40px);
            background: var(--success-color);
        }

        .timeline-item:last-child .timeline-line {
            display: none;
        }

        .timeline-content {
            background: var(--lightest-bg);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid var(--accent-color);
            transition: all 0.3s;
        }

        .timeline-content:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .timeline-date {
            color: var(--primary-color);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .timeline-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
            font-size: 16px;
        }

        .timeline-description {
            color: var(--text-gray);
            line-height: 1.6;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-gray);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .reject-message-box {
            background: #fee2e2;
            border-left: 4px solid #dc2626;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .reject-message-box h6 {
            color: #991b1b;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .reject-message-box p {
            color: #7f1d1d;
            margin: 0;
            line-height: 1.6;
        }

        .btn-back {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: var(--lightest-bg);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('report.monitoring') }}">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Pengaduan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="fas fa-user me-1"></i>{{ Auth::user()->name ?? Auth::user()->email }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card main-card">
            <!-- Header -->
            <div class="card-header-custom">
                <h2 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    Detail & Progress Pengaduan
                </h2>
                <p class="mb-0 mt-2 opacity-75">Pantau perkembangan penanganan pengaduan Anda secara real-time</p>
            </div>

            <!-- Report Details -->
            <div class="report-detail-section">
                <h4 class="mb-4"><i class="fas fa-file-alt me-2"></i>Informasi Pengaduan</h4>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-hashtag me-2"></i>ID Laporan</div>
                            <div class="info-value">#{{ $report->id }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-calendar me-2"></i>Tanggal Dibuat</div>
                            <div class="info-value">{{ $report->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-map-marker-alt me-2"></i>Lokasi</div>
                            <div class="info-value">
                                {{ $report->province_name ?? $report->province }}<br>
                                <small>{{ $report->regency_name ?? $report->regency }}, {{ $report->subdistrict_name ?? $report->subdistrict }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-tag me-2"></i>Kategori</div>
                            <div class="info-value">{{ $report->type }}</div>
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="fas fa-comment-alt me-2"></i>Deskripsi</div>
                    <div class="info-value">{{ $report->description }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="fas fa-info-circle me-2"></i>Status Pengaduan</div>
                    <div class="info-value">
                        @if($report->response)
                            @if($report->response->response_status === 'ON_PROCESS')
                                <span class="status-badge status-on-process">
                                    <i class="fas fa-spinner me-1"></i>Sedang Diproses
                                </span>
                            @elseif($report->response->response_status === 'DONE')
                                <span class="status-badge status-done">
                                    <i class="fas fa-check-circle me-1"></i>Selesai
                                </span>
                            @else
                                <span class="status-badge status-reject">
                                    <i class="fas fa-times-circle me-1"></i>Ditolak
                                </span>
                            @endif
                        @else
                            <span class="status-badge status-waiting">
                                <i class="fas fa-clock me-1"></i>Menunggu Ditanggapi
                            </span>
                        @endif
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="fas fa-image me-2"></i>Gambar Pengaduan</div>
                    <div class="info-value mt-2">
                        @if($report->getRawOriginal('image'))
                        <img src="{{ asset('storage/' . $report->getRawOriginal('image')) }}" 
                             alt="Gambar Pengaduan" 
                             class="img-fluid" 
                             style="max-width: 100%; max-height: 400px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); cursor: pointer;"
                             onclick="showImageModal('{{ asset('storage/' . $report->getRawOriginal('image')) }}')">
                        @else
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height: 300px; border-radius: 10px; border: 2px dashed #dee2e6;">
                            <div class="text-center text-muted">
                                <i class="fas fa-image fa-3x mb-2"></i>
                                <p>Tidak ada gambar</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Staff Info -->
                @if($report->response && $report->response->staff)
                <div class="staff-info-card text-center">
                    <i class="fas fa-user-tie"></i>
                    <h5 class="mb-2">Petugas yang Menangani</h5>
                    <h4 class="mb-1">{{ $report->response->staff->name }}</h4>
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-envelope me-2"></i>{{ $report->response->staff->email }}
                    </p>
                    @if($report->response->staff->staffProvince)
                    <p class="mb-0 mt-2 opacity-75">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Wilayah: {{ $report->response->staff->staffProvince->province }}
                    </p>
                    @endif
                </div>
                @endif

                <!-- Reject Message -->
                @if($report->response && $report->response->response_status === 'REJECT' && $report->response->reject_message)
                <div class="reject-message-box">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Alasan Penolakan</h6>
                    <p>{{ $report->response->reject_message }}</p>
                </div>
                @endif

                <!-- Progress Timeline -->
                <div class="mt-5">
                    <h4 class="mb-4">
                        <i class="fas fa-history me-2"></i>Riwayat Progress Penanganan
                    </h4>

                    @if($report->response && $report->response->progress && !empty($report->response->progress->histories))
                        <ul class="timeline">
                            @foreach(array_reverse($report->response->progress->histories) as $index => $history)
                                <li class="timeline-item">
                                    <div class="timeline-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    @if($index < count($report->response->progress->histories) - 1)
                                        <div class="timeline-line"></div>
                                    @endif
                                    <div class="timeline-content">
                                        <div class="timeline-date">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($history['created_at'])->format('d M Y, H:i') }} WIB
                                        </div>
                                        <div class="timeline-title">
                                            Update #{{ count($report->response->progress->histories) - $index }}
                                        </div>
                                        <div class="timeline-description">
                                            {{ $history['response_progress'] }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list"></i>
                            <h5>Belum ada progress</h5>
                            <p class="text-muted">
                                @if(!$report->response)
                                    Pengaduan Anda sedang menunggu untuk ditanggapi oleh petugas.
                                @else
                                    Progress penanganan akan ditampilkan di sini ketika petugas memberikan update.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('report.monitoring') }}" class="btn btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Pengaduan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel"><i class="fas fa-image me-2"></i>Detail Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Detail Gambar" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showImageModal(imageUrl) {
            document.getElementById('modalImage').src = imageUrl;
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }
    </script>
</body>
</html>
