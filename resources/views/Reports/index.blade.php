    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Monitor Pengaduan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
            integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <style>
            /* Colors */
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

            /* Reset */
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

            /* Navbar */
            .navbar {
                background-color: var(--primary);
                color: white;
                padding: 12px 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }

            .navbar .logo {
                font-size: 1.2rem;
                font-weight: 600;
                color: white;
                text-decoration: none;
            }

            .navbar .nav-links {
                display: flex;
                align-items: center;
            }

            .navbar .username {
                margin-right: 15px;
                font-weight: 500;
            }

            .navbar .logout-btn {
                background-color: var(--primary-dark);
                color: white;
                border: none;
                padding: 8px 16px;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .navbar .logout-btn:hover {
                background-color: var(--secondary);
                transform: translateY(-1px);
            }

            /* Accordion */
            .accordion {
                margin: 20px auto;
                padding: 10px;
                max-width: 650px;
                background-color: white;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                border: 1px solid #E0E0E0;
            }

            .accordion-item {
                margin-bottom: 10px;
            }

            .accordion-header button {
                width: 100%;
                padding: 8px 12px;
                font-size: 1rem;
                background-color: var(--accent);
                border: none;
                border-radius: 5px;
                text-align: left;
                color: var(--light-bg);
                cursor: pointer;
            }

            .accordion-header button:hover {
                background-color: var(--secondary);
            }

            .accordion-body {
                padding: 10px;
                background-color: var(--lightest-bg);
                border: 1px solid var(--secondary);
                border-radius: 5px;
                margin-top: 5px;
            }
        </style>
    </head>

    <body>
        <nav class="navbar">
            <div class="container">
                <a href="{{ route('report.article') }}" class="logo">My App</a>
                <div class="nav-links">
                    @auth
                        <span class="username">Hi, {{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </nav>
        <div class="container">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <div class="content">
            @if ($reports->isEmpty())
                <div class="container">
                    <p class="text-center">Belum ada pengaduan yang dibuat.</p>
                </div>
            @else
                <div class="accordion" id="reportAccordion">
                    @foreach ($reports as $report)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $report->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $report->id }}" aria-expanded="false"
                                    aria-controls="collapse{{ $report->id }}">
                                    Pengaduan {{ $report->created_at->format('d F Y') }}
                                </button>
                            </h2>
                            <div id="collapse{{ $report->id }}" class="accordion-collapse collapse"
                                aria-labelledby="heading{{ $report->id }}" data-bs-parent="#reportAccordion">
                                <div class="accordion-body">
                                    <ul class="nav nav-tabs" id="reportTabs{{ $report->id }}" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="data-tab-{{ $report->id }}"
                                                data-bs-toggle="tab" data-bs-target="#data{{ $report->id }}"
                                                type="button" role="tab" aria-controls="data{{ $report->id }}"
                                                aria-selected="true">
                                                Data
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="image-tab-{{ $report->id }}"
                                                data-bs-toggle="tab" data-bs-target="#image{{ $report->id }}"
                                                type="button" role="tab" aria-controls="image{{ $report->id }}"
                                                aria-selected="false">
                                                Gambar
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="status-tab-{{ $report->id }}"
                                                data-bs-toggle="tab" data-bs-target="#status{{ $report->id }}"
                                                type="button" role="tab" aria-controls="status{{ $report->id }}"
                                                aria-selected="false">
                                                Status
                                            </button>
                                        </li>
                                    </ul>
                                    <div class="tab-content mt-3" id="reportTabsContent{{ $report->id }}">
                                        <!-- Data Tab -->
                                        <div class="tab-pane fade show active" id="data{{ $report->id }}"
                                            role="tabpanel" aria-labelledby="data-tab-{{ $report->id }}">
                                            <p><strong>Tipe:</strong> {{ $report->type }}</p>
                                            <p><strong>Deskripsi:</strong> {{ $report->description }}</p>
                                            <p><strong>Lokasi:</strong>
                                            <p><strong>Provinsi:</strong>
                                                {{ $report->province_name ?? 'Tidak Diketahui' }}</p>
                                            <p><strong>Kabupaten:</strong>
                                                {{ $report->regency_name ?? 'Tidak Diketahui' }}</p>
                                            <p><strong>Kecamatan:</strong>
                                                {{ $report->subdistrict_name ?? 'Tidak Diketahui' }}</p>
                                            <p><strong>Desa:</strong> {{ $report->village_name ?? 'Tidak Diketahui' }}
                                            </p>
                                            </p>


                                        </div>
                                        <!-- Image Tab -->
                                        <div class="tab-pane fade" id="image{{ $report->id }}" role="tabpanel"
                                            aria-labelledby="image-tab-{{ $report->id }}">
                                            @if ($report->getRawOriginal('image'))
                                                <img src="{{ asset('storage/' . $report->getRawOriginal('image')) }}"
                                                    class="card-img-top img-fluid" 
                                                    alt="Gambar Pengaduan"
                                                    style="max-height: 500px; object-fit: contain; cursor: pointer;"
                                                    onclick="showImageModal('{{ asset('storage/' . $report->getRawOriginal('image')) }}')">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center bg-light" style="height: 300px;">
                                                    <div class="text-center text-muted">
                                                        <i class="fas fa-image fa-3x mb-2"></i>
                                                        <p>Tidak ada gambar</p>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Status Tab -->
                                        <div class="tab-pane fade" id="status{{ $report->id }}" role="tabpanel"
                                            aria-labelledby="status-tab-{{ $report->id }}">
                                            <p><strong>Status Pengaduan:</strong>
                                                @if ($report->response)
                                                    @if($report->response->response_status === 'ON_PROCESS')
                                                        <span class="badge bg-primary">Sedang Diproses</span>
                                                    @elseif($report->response->response_status === 'DONE')
                                                        <span class="badge bg-success">Selesai</span>
                                                    @else
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-warning text-dark">Menunggu Respon</span>
                                                @endif
                                            </p>

                                            @if ($report->response && $report->response->staff)
                                                <p><strong>Petugas Penanganan:</strong> {{ $report->response->staff->name }}</p>
                                            @endif

                                            <div class="d-flex gap-2 mt-3">
                                                <a href="{{ route('report.track', $report->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-chart-line me-1"></i>Lihat Progress Lengkap
                                                </a>
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="showDeleteModal({{ $report->id }})">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus pengaduan ini?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form id="deleteForm" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            function showDeleteModal(reportId) {
                const deleteForm = document.getElementById('deleteForm');
                const deleteAction = "{{ route('reports.destroy', ':id') }}".replace(':id', reportId);
                deleteForm.action = deleteAction;

                // Show the modal
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
            }

            // Close modal after the form submission
            document.getElementById('deleteForm').addEventListener('submit', function(event) {
                // Prevent the default form submission (to allow the modal to close first)
                event.preventDefault();

                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

                // Perform the form submission
                this.submit();

                // Hide the modal
                deleteModal.hide();
            });
        </script>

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

        <script>
            function showImageModal(imageUrl) {
                document.getElementById('modalImage').src = imageUrl;
                const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
                imageModal.show();
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
