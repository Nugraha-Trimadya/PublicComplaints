<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #42D4B4;
            --primary-dark: #2AB899;
            --secondary: #34C3A3;
            --light-bg: #F8F9FA;
            --lightest-bg: #FFFFFF;
            --dark-text: #2C3E50;
            --gray-text: #95A5A6;
            --border-color: #E8E8E8;
            --orange: #FF6B35;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: var(--dark-text);
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Report Card */
        .report-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .report-card h5 {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 12px;
        }

        .report-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 13px;
            color: var(--gray-text);
        }

        .report-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .report-image {
            margin-top: 15px;
            border-radius: 8px;
            overflow: hidden;
        }

        .report-image img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            cursor: pointer;
        }

        /* Comment Form */
        .comment-form {
            background-color: white;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .comment-form textarea {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            resize: vertical;
            min-height: 80px;
        }

        .comment-form textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
        }

        .btn-submit {
            background-color: var(--orange);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 24px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-submit:hover {
            background-color: #E55A2B;
            transform: translateY(-1px);
        }

        /* Comments Section */
        .comments-wrapper {
            background-color: white;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .comments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .comments-header h6 {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark-text);
            margin: 0;
        }

        .comments-count {
            background-color: var(--orange);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .comment-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #F5F5F5;
        }

        .comment-item:last-child {
            border-bottom: none;
        }

        .comment-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .comment-content {
            flex: 1;
        }

        .comment-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .comment-author {
            font-weight: 600;
            font-size: 14px;
            color: var(--dark-text);
        }

        .comment-time {
            font-size: 12px;
            color: var(--gray-text);
        }

        .comment-text {
            font-size: 14px;
            line-height: 1.5;
            color: #5A5A5A;
            margin-bottom: 8px;
        }

        .comment-actions {
            display: flex;
            gap: 15px;
            font-size: 13px;
        }

        .comment-action {
            color: var(--gray-text);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }

        .comment-action:hover {
            color: var(--primary);
        }

        .no-comments {
            text-align: center;
            padding: 30px;
            color: var(--gray-text);
            font-size: 14px;
        }

        /* Back button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 15px;
            transition: all 0.2s;
        }

        .back-btn:hover {
            color: var(--primary-dark);
            gap: 8px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .report-card, .comment-form, .comments-wrapper {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Back Button -->
    <a href="{{ route('report.article') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengaduan
    </a>

    <!-- Report Card -->
    <div class="report-card">
        <h5>{{ $report->description }}</h5>
        <div class="report-meta">
            <span><i class="fas fa-tag"></i> {{ $report->type }}</span>
            <span><i class="fas fa-map-marker-alt"></i> {{ $report->village_name }}, {{ $report->regency_name }}</span>
            <span><i class="fas fa-clock"></i> {{ $report->created_at->diffForHumans() }}</span>
        </div>

        @if ($report->getRawOriginal('image'))
            <div class="report-image">
                <img src="{{ asset('storage/' . $report->getRawOriginal('image')) }}" 
                     alt="Gambar Pengaduan"
                     onclick="showImageModal('{{ asset('storage/' . $report->getRawOriginal('image')) }}')">
            </div>
        @endif
    </div>

    <!-- Comment Form -->
    <div class="comment-form">
        <form action="{{ route('report.comment', $report->id) }}" method="POST">
            @csrf
            <textarea name="comment" 
                      class="form-control" 
                      placeholder="Add comment..." 
                      required></textarea>
            <div class="form-actions">
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
    </div>

    <!-- Comments Section -->
    <div class="comments-wrapper">
        <div class="comments-header">
            <h6>Comments <span class="comments-count">{{ $report->comments->count() }}</span></h6>
            <small style="color: var(--gray-text); font-size: 13px;">Most recent</small>
        </div>

        @forelse($report->comments as $comment)
            <div class="comment-item">
                <div class="comment-avatar">
                    {{ strtoupper(substr($comment->user ? $comment->user->name : 'Guest', 0, 1)) }}
                </div>
                <div class="comment-content">
                    <div class="comment-header">
                        <span class="comment-author">{{ $comment->user ? $comment->user->name : 'Guest User' }}</span>
                        <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="comment-text">
                        {{ $comment->comment }}
                    </div>
                    <div class="comment-actions">
                        <span class="comment-action">
                            <i class="far fa-thumbs-up"></i> 0
                        </span>
                        <span class="comment-action">
                            <i class="far fa-comment"></i> Reply
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-comments">
                <i class="far fa-comments" style="font-size: 32px; color: var(--gray-text); margin-bottom: 10px;"></i>
                <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
            </div>
        @endforelse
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showImageModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
        imageModal.show();
    }
</script>
</body>
</html>
