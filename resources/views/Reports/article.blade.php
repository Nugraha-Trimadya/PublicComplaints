<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forum Pengaduan Masyarakat</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            color: var(--dark-text);
        }

        header {
            background-color: var(--primary);
            color: white;
            text-align: center;
            padding: 1.5rem 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        header h1 {
            font-weight: 600;
            font-size: 1.5rem;
            margin: 0;
        }

        .info-box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 18px 20px;
            margin-bottom: 20px;
            border: 1px solid #E8F8F5;
        }

        .info-box h4 {
            color: var(--dark-text);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .info-box ol {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .info-box ol li {
            color: var(--gray-text);
            font-size: 0.85rem;
            margin-bottom: 6px;
        }

        .report-card {
            background-color: white;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(66, 212, 180, 0.15);
            border-color: var(--primary);
        }

        .report-card img {
            object-fit: cover;
            height: 180px;
        }

        .report-card .card-body {
            padding: 1.2rem;
        }

        .report-card .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 10px;
        }

        .report-card .card-text {
            font-size: 0.85rem;
            color: var(--gray-text);
            line-height: 1.5;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(66, 212, 180, 0.3);
        }

        .btn-danger {
            background: #FF6B6B;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #EE5A52;
            transform: translateY(-1px);
        }

        .pagination .page-link {
            color: var(--primary);
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            margin: 0 3px;
            font-weight: 500;
        }

        .pagination .page-link:hover {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        #noDataAlert {
            text-align: center;
            background-color: white;
            color: var(--gray-text);
            border-radius: 10px;
            padding: 30px;
            border: 1px solid #E0E0E0;
        }

        .floating-buttons {
            position: fixed;
            right: 25px;
            bottom: 25px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 999;
        }

        .floating-buttons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            background-color: var(--primary);
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            text-decoration: none;
            box-shadow: 0px 4px 12px rgba(66, 212, 180, 0.3);
            transition: all 0.3s ease;
        }

        .floating-buttons a:hover {
            transform: scale(1.1);
            background-color: var(--primary-dark);
            box-shadow: 0px 6px 15px rgba(66, 212, 180, 0.4);
        }

        .badge {
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .badge.bg-warning {
            background-color: #FFA726 !important;
        }

        .badge.bg-success {
            background-color: var(--primary) !important;
        }

        .badge.bg-danger {
            background-color: #FF6B6B !important;
        }

        /* Make the pagination better for small screens */
        .pagination {
            justify-content: center;
        }

        /* Adjust floating button on smaller screens */
        @media (max-width: 768px) {
            .floating-buttons {
                right: 20px;
            }
        }

    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <h1>Layanan Pengaduan Publik</h1>
        <p>Sampaikan laporan Anda secara mudah dan cepat</p>
    </header>

    <!-- Tombol mengambang -->
    <div class="floating-buttons">
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer;">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>
        <a href="{{ route('report.monitoring') }}"><i class="fa-solid fa-exclamation"></i></a>
        <a href="#"><i class="fa-solid fa-pen-clip"></i></a>
    </div>

    <!-- Main Content -->
    <main class="container my-4">
        <div class="row">
            <!-- Bagian Kiri -->
            <div class="col-md-8">
                <!-- Filter -->
                <div class="d-flex mb-3">
                    <form class="d-flex" role="search" action="{{ route('report.article') }}" method="GET">
                        <input type="text" name="search_provinsi" class="form-control me-2" placeholder="Cari Provinsi...">
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>

                <!-- Daftar Pengaduan -->
                @forelse ($reports as $report)
                    <div class="card mb-4 report-card" data-province-name="{{ $report->province_name }}">
                        @if($report->getRawOriginal('image'))
                            <img src="{{ asset('storage/' . $report->getRawOriginal('image')) }}" 
                                 class="card-img-top" 
                                 alt="Gambar Pengaduan"
                                 style="max-height: 300px; object-fit: cover; cursor: pointer;"
                                 onclick="showImageModal('{{ asset('storage/' . $report->getRawOriginal('image')) }}')">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 300px;">
                                <div class="text-center text-muted">
                                    <i class="fas fa-image fa-3x mb-2"></i>
                                    <p>Tidak ada gambar</p>
                                </div>
                            </div>
                        @endif
                        @if(false)
                            <img src="{{ asset('images/default.jpg') }}" 
                                 class="card-img-top" 
                                 alt="Gambar Default"
                                 style="max-height: 300px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <a href="{{ route('reports.show', $report->id) }}">{{ $report->description }}</a>
                            <p class="text-muted small">
                                Provinsi: {{ $report->province_name }}<br>
                                Kota: {{ $report->regency_name }}<br>
                                Kecamatan: {{ $report->subdistrict_name }}<br>
                                Kelurahan: {{ $report->village_name }}
                            </p>
                            <p class="text-muted small">{{ $report->created_at->format('d M Y') }}</p>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <span class="me-3"><i
                                            class="fa-solid fa-heart me-1 text-danger"></i>{{ $report->voting }}</span>
                                    <span><i class="fa-solid fa-eye me-1 text-primary"></i>{{ $report->viewers }}</span>
                                </div>
                                <form action="{{ route('report.vote', $report->id) }}" method="POST">
                                    @csrf
                                    @if (in_array($report->id, session('voted_reports', [])))
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-thumbs-down me-2"></i>Unvote
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-thumbs-up me-2"></i>Vote
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div id="noDataAlert" class="alert">
                        Tidak ada laporan yang ditemukan.
                    </div>
                @endforelse

                <!-- Pagination -->
                <div class="pagination">
                    {{ $reports->links() }}
                </div>
            </div>

            <!-- Bagian Kanan -->
            <div class="col-md-4">
                <div class="info-box">
                    <h4>Informasi Pembuatan Pengaduan</h4>
                    <ol class="small">
                        <li>Pengaduan hanya dapat dibuat oleh pengguna terdaftar.</li>
                        <li>Isi data laporan secara benar dan lengkap.</li>
                        <li>Pengaduan akan diproses dalam 2x24 jam.</li>
                        <li>
                            <a href="{{ route('report.create') }}" class="text-decoration-none text-primary">Buat
                                Pengaduan</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </main>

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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function showImageModal(imageUrl) {
            document.getElementById('modalImage').src = imageUrl;
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }
    </script>
</body>

</html>
