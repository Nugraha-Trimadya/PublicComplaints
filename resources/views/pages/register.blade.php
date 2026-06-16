<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .main-container {
            display: flex;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            max-width: 700px;
            width: 100%;
        }

        .form-section {
            flex: 1;
            padding: 35px 40px;
            background-color: white;
        }

        .back-btn {
            color: var(--gray-text);
            font-size: 1.2rem;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 15px;
            transition: color 0.3s;
        }

        .back-btn:hover {
            color: var(--primary);
        }

        .form-section h2 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--dark-text);
        }

        .form-label {
            color: var(--dark-text);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #E0E0E0;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(66, 212, 180, 0.1);
        }

        .form-control::placeholder {
            color: #BDC3C7;
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 10px;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(66, 212, 180, 0.3);
        }

        .divider {
            margin: 20px 0;
            text-align: center;
            font-size: 0.85rem;
            color: var(--gray-text);
        }

        .small-text {
            font-size: 0.9rem;
            text-align: center;
            color: var(--gray-text);
        }

        .small-text a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .small-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }
            
            .form-section {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>

    <div class="main-container">
        <!-- Form Register -->
        <div class="form-section">
            <a href="{{ url('/') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            
            <h2>Register</h2>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="example@email.com" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary">Daftar</button>
            </form>

            <div class="divider">atau</div>
            <p class="small-text">Sudah punya akun? <a href="{{ route('login') }}">Login Sekarang</a></p>
        </div>
    </div>

</body>
</html>
