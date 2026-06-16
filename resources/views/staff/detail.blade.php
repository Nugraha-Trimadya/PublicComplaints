<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .card-img-top {
            transition: transform 0.3s ease-in-out;
        }
        .card-img-top:hover {
            transform: scale(1.05);
        }

        .comment-card {
            opacity: 0;
            animation: fadeInUp 0.6s forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .comment-form {
            transition: all 0.3s ease;
        }
        .comment-form:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container py-5 d-flex justify-content-center gap-4">
        <div class="row g-4 w-100">
            <div class="col-12">
                <div class="card border-0 shadow-lg overflow-hidden">
                    <div class="col-md-6">
                        <h1 class="mb-2">
                            <strong>Penulis:</strong> 
                            {{ $report->user->email ?? 'Penulis tidak tersedia' }} 👤
                        </h1>
                        <p class="mb-2">
                            <strong>Tanggal:</strong> 
                            {{ $report->created_at ? $report->created_at->format('Y-m-d') : 'Tanggal tidak tersedia' }} 📅
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/' . ($report->image ?? 'default.jpg')) }}" 
                         class="card-img-top img-fluid" 
                         alt="Image of {{ $report->name ?? 'No Name' }}" 
                         style="height: 400px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-3 fw-bold">
                            {{ $report->description ?? 'Deskripsi tidak tersedia' }}
                        </h2>
                    </div>

                    <div class="d-flex mb-3 gap-2">
                        @if(is_null($report->response?->response_status))
                        <form action="{{ route('response.status', $report->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="response_status" value="ON_PROCESS">
                            <button class="btn btn-primary" type="submit">Berikan Progres</button>
                        </form>
                        <form action="{{ route('response.status', $report->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="response_status" value="REJECT">
                            <button class="btn btn-danger" type="submit">Reject</button>
                        </form>
                        @elseif($report->response?->response_status === 'ON_PROCESS')
                        <form action="{{ route('response.progress.store', $report->id) }}" method="POST">
                            @csrf
                            <div class="container mt-4">
                                <div class="card p-4 shadow-sm">
                                    <h4 class="card-title mb-4">Kirim Response Progress</h4>
                                    <div class="mb-3">
                                        <label for="response_progress" class="form-label">Response Progress</label>
                                        <textarea name="response_progress" id="response_progress" class="form-control" rows="6" placeholder="Tulis response progress..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Kirim Response Progress</button>
                                </div>
                            </div>
                        </form>
                        @else
                        <h1>Status: {{ $report->response?->response_status }}</h1>
                        @endif
                    </div>

                    <!-- Progress Section -->
                    <div class="container mt-4">
                        <h3>Progress Pengaduan:</h3>
                        @if($report->response && $report->response->progress && !empty($report->response->progress->histories))
                            <ul>
                                @foreach ($report->response->progress->histories as $history)
                                    <li>
                                        <strong>{{ \Carbon\Carbon::parse($history['created_at'])->format('d M Y H:i') }}:</strong>
                                        {{ $history['response_progress'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p>Belum ada progress untuk pengaduan ini.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
