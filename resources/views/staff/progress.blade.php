<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Progress Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #42D4B4;
            --primary-dark: #2AB899;
            --success-color: #10b981;
            --text-gray: #6b7280;
            --border-gray: #e5e7eb;
            --light-bg: #E8F8F5;
            --dark-text: #2C3E50;
        }

        body {
            background-color: var(--light-bg);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Poppins', sans-serif;
        }

        .main-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            overflow: hidden;
            border: 1px solid #E0E0E0;
        }

        .card-header-custom {
            background: var(--primary-color);
            color: white;
            padding: 25px;
            border: none;
        }

        .report-info {
            background: white;
            padding: 20px;
            border-bottom: 1px solid var(--border-gray);
        }

        .progress-container {
            background: white;
            padding: 30px 25px;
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
            background: #f9fafb;
            padding: 20px;
            border-radius: 12px;
            border-left: 3px solid var(--success-color);
        }

        .timeline-date {
            color: var(--text-gray);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .timeline-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .timeline-description {
            color: var(--text-gray);
            line-height: 1.6;
        }

        .add-progress-form {
            background: #f0f4f8;
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
        }

        .btn-custom {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-on-process {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-done {
            background: #d1fae5;
            color: #065f46;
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
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background: rgba(0,0,0,0.2);">
        <div class="container">
            <a class="navbar-brand" href="{{ route('staff.response') }}">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card main-card">
            <!-- Header -->
            <div class="card-header-custom">
                <h2 class="mb-0">
                    <i class="fas fa-clipboard-check me-2"></i>
                    Tracking Progress Pengaduan
                </h2>
            </div>

            <!-- Report Info -->
            <div class="report-info">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="mb-2"><strong><i class="fas fa-hashtag me-2"></i>ID Laporan:</strong> #{{ $report->id }}</p>
                        <p class="mb-2"><strong><i class="fas fa-user me-2"></i>Pengadu:</strong> {{ $report->user->name ?? $report->user->email }}</p>
                        <p class="mb-2"><strong><i class="fas fa-envelope me-2"></i>Email:</strong> {{ $report->user->email }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="mb-2"><strong><i class="fas fa-map-marker-alt me-2"></i>Lokasi:</strong> {{ $report->province_name }}</p>
                        <p class="mb-2"><strong><i class="fas fa-calendar me-2"></i>Tanggal Laporan:</strong> {{ $report->created_at->format('d M Y, H:i') }}</p>
                        <p class="mb-2">
                            <strong><i class="fas fa-info-circle me-2"></i>Status:</strong> 
                            @if($report->response)
                                @if($report->response->response_status === 'ON_PROCESS')
                                    <span class="status-badge status-on-process">Sedang Diproses</span>
                                @elseif($report->response->response_status === 'DONE')
                                    <span class="status-badge status-done">Selesai</span>
                                @else
                                    <span class="status-badge" style="background: #fee2e2; color: #991b1b;">Ditolak</span>
                                @endif
                            @else
                                <span class="status-badge" style="background: #fef3c7; color: #92400e;">Menunggu</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="mt-2">
                    <strong><i class="fas fa-comment-alt me-2"></i>Deskripsi:</strong>
                    <p class="mb-0 mt-2 text-muted">{{ $report->description }}</p>
                </div>
                @if($report->getRawOriginal('image'))
                <div class="mt-3">
                    <strong><i class="fas fa-image me-2"></i>Gambar Pengaduan:</strong><br>
                    <img src="{{ asset('storage/' . $report->getRawOriginal('image')) }}" alt="Gambar Pengaduan" class="img-fluid mt-2" style="max-width: 400px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); cursor: pointer;" onclick="showImageModal('{{ asset('storage/' . $report->getRawOriginal('image')) }}')">
                </div>
                @else
                <div class="mt-3">
                    <strong><i class="fas fa-image me-2"></i>Gambar Pengaduan:</strong><br>
                    <div class="d-flex align-items-center justify-content-center bg-light mt-2" style="max-width: 400px; height: 250px; border-radius: 10px; border: 2px dashed #dee2e6;">
                        <div class="text-center text-muted">
                            <i class="fas fa-image fa-3x mb-2"></i>
                            <p>Tidak ada gambar</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Progress Timeline -->
            <div class="progress-container">
                <h4 class="mb-4">
                    <i class="fas fa-history me-2"></i>Riwayat Progress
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
                                        {{ \Carbon\Carbon::parse($history['created_at'])->format('d M Y, H:i') }}
                                    </div>
                                    <div class="timeline-title">
                                        Progress Update #{{ count($report->response->progress->histories) - $index }}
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
                        <p>Progress pengaduan akan ditampilkan di sini</p>
                    </div>
                @endif

                <!-- Add Progress Form (Staff Only) -->
                @if($report->response && $report->response->response_status === 'ON_PROCESS')
                <div class="add-progress-form">
                    <h5 class="mb-3">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Progress Baru
                    </h5>
                    <form action="{{ route('response.progress.store', $report->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="response_progress" class="form-label">Deskripsi Progress</label>
                            <textarea name="response_progress" id="response_progress" 
                                      class="form-control" rows="4" 
                                      placeholder="Contoh: Sudah dilakukan survey lapangan, masalah ditemukan di jalan utama..."
                                      required></textarea>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Jelaskan update terbaru mengenai penanganan pengaduan ini
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Progress
                            </button>
                            <button type="button" class="btn btn-success btn-custom" data-bs-toggle="modal" data-bs-target="#markDoneModal">
                                <i class="fas fa-check-circle me-2"></i>Tandai Selesai
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Mark as Done -->
    <div class="modal fade" id="markDoneModal" tabindex="-1" aria-labelledby="markDoneModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="markDoneModalLabel">
                        <i class="fas fa-check-circle me-2"></i>Tandai Pengaduan Selesai
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('response.mark-done', $report->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin pengaduan ini sudah selesai ditangani?</p>
                        <div class="mb-3">
                            <label for="completion_message" class="form-label">Pesan Penyelesaian (Opsional)</label>
                            <textarea class="form-control" id="completion_message" name="completion_message" rows="3"
                                      placeholder="Berikan ringkasan hasil penanganan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i>Ya, Tandai Selesai
                        </button>
                    </div>
                </form>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Image modal function
        function showImageModal(imageUrl) {
            document.getElementById('modalImage').src = imageUrl;
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }

        // Auto-hide success alerts
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert-success').fadeOut('slow');
            }, 3000);
        });
    </script>
</body>
</html>
