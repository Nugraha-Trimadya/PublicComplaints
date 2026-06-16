<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Forum Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" crossorigin="anonymous">
    <style>
        /* Warna Utama */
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: var(--lightest-bg);
            padding: 20px;
        }

        .main-section {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border-radius: 20px;
            padding: 50px 60px;
            max-width: 850px;
            width: 90%;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #E0E0E0;
            position: relative;
        }

        .text-section {
            text-align: center;
            max-width: 600px;
        }

        .text-section h1 {
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .text-section h1 span {
            color: var(--primary);
        }

        .text-section p {
            font-size: 1rem;
            margin-top: 15px;
            margin-bottom: 30px;
            color: var(--gray-text);
            line-height: 1.6;
        }

        .text-section .btn {
            background-color: var(--primary);
            color: white;
            font-weight: 500;
            border: none;
            padding: 12px 35px;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .text-section .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(66, 212, 180, 0.4);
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
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 55px !important;
            height: 55px !important;
            background-color: var(--primary) !important;
            border-radius: 50% !important;
            color: white !important;
            font-size: 1.4rem !important;
            text-decoration: none !important;
            box-shadow: 0px 4px 12px rgba(66, 212, 180, 0.3) !important;
            transition: all 0.3s ease !important;
        }

        .floating-buttons a:hover {
            transform: scale(1.1) !important;
            background-color: var(--primary-dark) !important;
            box-shadow: 0px 6px 15px rgba(66, 212, 180, 0.5) !important;
        }

        @media (max-width: 768px) {
            .main-section {
                padding: 40px 30px;
            }

            .text-section h1 {
                font-size: 2rem;
            }

            .text-section p {
                font-size: 0.95rem;
            }

            .floating-buttons {
                right: 15px;
                bottom: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Tombol mengambang -->
    <div class="floating-buttons">
        <a href="{{ route('login') }}" title="Login"><i class="fa-solid fa-user"></i></a>
        <a href="{{ route('report.article') }}" title="Lihat Pengaduan"><i class="fa-solid fa-exclamation"></i></a>
        <a href="{{ route('report.create') }}" title="Buat Laporan"><i class="fa-solid fa-pen-clip"></i></a>
    </div>

    <div class="main-section">
        <div class="text-section">
            <h1>Selamat Datang di Forum<br><span>Pengaduan</span> Masyarakat Online</h1>
            <p>Tuliskan keluhan Anda disini. Kami siap mendengarkan dan membantu menyelesaikan permasalahan Anda dengan cepat dan tepat.</p>
            <a href="{{ route('login') }}" class="btn">Mulai</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>
