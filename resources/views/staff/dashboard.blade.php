<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Staff</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            font-family: 'Poppins', sans-serif;
            background-color: var(--lightest-bg);
        }

        .navbar {
            background: var(--primary) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 0.8rem 1rem;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(66, 212, 180, 0.3);
        }

        .btn-success {
            background-color: var(--secondary);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
        }

        .btn-success:hover {
            background-color: var(--primary-dark);
        }

        .btn-warning {
            background-color: #FFA726;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-warning:hover {
            background-color: #FB8C00;
        }

        .btn-danger {
            background-color: #FF6B6B;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-danger:hover {
            background-color: #EE5A52;
        }

        .table {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .table thead {
            background-color: var(--primary);
            color: white;
        }

        .table th {
            font-weight: 600;
            font-size: 0.9rem;
            padding: 12px;
        }

        .table td {
            font-size: 0.85rem;
            color: var(--dark-text);
            padding: 12px;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: var(--light-bg);
        }

        h3 {
            color: var(--dark-text);
            font-weight: 600;
            font-size: 1.3rem;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .alert-success {
            background-color: #D4EDDA;
            color: #155724;
        }

        .alert-danger {
            background-color: #F8D7DA;
            color: #721C24;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-clipboard-list me-2"></i>Dashboard Staff</a>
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
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link" style="color: white;">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <h3 class="text-center mb-4">
            <i class="fas fa-map-marker-alt me-2"></i>
            Daftar Pengaduan - {{ Auth::user()->staffProvince ? Auth::user()->staffProvince->province : 'Semua Provinsi' }}
        </h3>
        <button class="btn btn-success mb-3"><i class="fas fa-file-export me-2"></i>Export</button>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Gambar & Pengirim</th>
                    <th>Lokasi & Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Vote</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                <tr>
                    <td class="text-center">
                        @if($report->getRawOriginal('image'))
                            <img src="{{ asset('storage/' . $report->getRawOriginal('image')) }}" 
                                 width="100" height="100" 
                                 class="rounded shadow-sm" 
                                 onclick="openImageModal('{{ asset('storage/' . $report->getRawOriginal('image')) }}')" 
                                 style="object-fit: cover; cursor: pointer; border: 2px solid #dee2e6;"
                                 onerror="this.onerror=null; this.src='{{ asset('images/default.jpg') }}';" />
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light rounded" 
                                 style="width: 100px; height: 100px; border: 2px dashed #dee2e6;">
                                <small class="text-muted text-center">
                                    <i class="fas fa-image fa-2x mb-2 d-block"></i>
                                    Tidak ada<br>gambar
                                </small>
                            </div>
                        @endif
                        <p class="mt-2 mb-0"><small class="text-muted">{{ $report->user->email }}</small></p>
                    </td>
                    <td>{{ $report->province_name }} <br> {{ $report->created_at->format('d M Y') }}</td>
                    <td>{{ $report->description }}</td>
                    <td>{{ $report->vote_count }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-cog me-1"></i>Aksi
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item text-danger" href="#" 
                                       onclick="showRejectModal({{ $report->id }}, '{{ $report->user->email }}'); return false;">
                                        <i class="fas fa-times-circle me-1"></i>Tolak
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-success" href="{{ route('response.show', $report->id)}}">
                                        <i class="fas fa-tasks me-1"></i>Proses penyelesaian
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>            
        </table>
    </div>

    <!-- Modal for Image -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <h5 class="mb-3">Detail Gambar</h5>
                    <img id="modalImage" src="" alt="Detail Gambar" class="img-fluid rounded">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Reject Confirmation -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="rejectModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Penolakan Pengaduan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Perhatian!</strong> Sebelum menolak pengaduan, pastikan Anda telah mengecek langsung ke lokasi.
                        </div>
                        
                        <p class="mb-3">
                            <strong>Pengadu:</strong> <span id="reporterEmail"></span>
                        </p>

                        <div class="mb-3">
                            <label class="form-label">
                                <strong>Apakah pengaduan ini sudah terselesaikan saat dicek di lapangan?</strong>
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_resolved" id="resolvedYes" value="yes" required>
                                <label class="form-check-label" for="resolvedYes">
                                    Ya, sudah terselesaikan
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_resolved" id="resolvedNo" value="no" required>
                                <label class="form-check-label" for="resolvedNo">
                                    Tidak, tidak ditemukan masalah / pengaduan tidak valid
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="rejectMessage" class="form-label">
                                <strong>Penjelasan / Pesan untuk Pengadu:</strong>
                            </label>
                            <textarea class="form-control" id="rejectMessage" name="reject_message" rows="4" 
                                      placeholder="Jelaskan alasan penolakan atau konfirmasi bahwa masalah sudah terselesaikan..." required></textarea>
                            <div class="form-text">
                                Pesan ini akan dikirimkan kepada pengadu melalui email.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-check me-1"></i>Konfirmasi Penolakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Function to open the image modal
        function openImageModal(imageUrl) {
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageUrl;
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }

        // Function to show reject modal
        function showRejectModal(reportId, reporterEmail) {
            document.getElementById('reporterEmail').textContent = reporterEmail;
            document.getElementById('rejectForm').action = '/response/reject/' + reportId;
            const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
            rejectModal.show();
        }

        // Auto-hide success alerts after 3 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert-success').fadeOut('slow');
            }, 3000);
        });
    </script>
</body>
</html>
