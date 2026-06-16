<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root {
            --primary: #42D4B4;
            --primary-dark: #2AB899;
            --secondary: #34C3A3;
            --light-bg: #E8F8F5;
            --lightest-bg: #F0F9F6;
            --dark-text: #2C3E50;
            --gray-text: #7F8C8D;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--lightest-bg);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        .btn-secondary {
            background-color: var(--gray-text);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
        }
        
        .btn-warning {
            background-color: #FFA726;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-success {
            background-color: var(--secondary);
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .table {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        h3, h5 {
            color: var(--dark-text);
            font-weight: 600;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #E0E0E0;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(66, 212, 180, 0.1);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Navbar -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Kelola Akun</h3>
            <div>
                <a href="{{ route('headstaff.dashboard') }}" class="btn btn-primary me-2">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-secondary" type="submit">Logout</button>
                </form>
            </div>
        </div>

        <!-- Feedback -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Konten Utama -->
        <div class="row">
            <!-- Daftar Akun Staff -->
            <div class="col-md-7">
                <h5>Akun Staff</h5>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Staff as $key => $staff)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $staff->email }}</td>
                            <td>
                                <form action="{{ route('headstaff.delete', ['id' => $staff->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                                <form action="{{ route('headstaff.reset', ['id' => $staff->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('POST') 
                                    <button class="btn btn-warning btn-sm" type="submit">Reset Password</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Form Buat Akun -->
            <div class="col-md-5">
                <h5>Buat Akun Staff</h5>
                <form id="createAccountForm" action="{{ route('headstaff.create') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Sandi</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan sandi" required>
                    </div>
                    <div class="mb-3">
                        <label for="province" class="form-label">Provinsi</label>
                        <select id="province_select" class="form-control" required>
                            <option value="" disabled selected>Pilih Provinsi</option>
                        </select>
                        <input type="hidden" id="province" name="province" required>
                    </div>
                    <button type="submit" class="btn btn-success">Buat</button>
                </form>
                
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            console.log('HeadStaff Account Form - Province Selector Initialized');
            
            // Auto-hide success alert after 3 seconds
            if ($('#successAlert').length) {
                setTimeout(function() {
                    $('#successAlert').fadeOut('slow', function() {
                        $(this).remove();
                    });
                }, 3000);
            }
            
            // Ambil data provinsi dari API
            $.getJSON('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json', function(data) {
                // Loop data provinsi untuk menambahkan ke dropdown
                $.each(data, function(index, province) {
                    $('#province_select').append(
                        `<option value="${province.id}" data-name="${province.name}">${province.name}</option>`
                    );
                });
                console.log('Provinces loaded:', data.length);
            }).fail(function() {
                alert("Gagal memuat data provinsi. Periksa koneksi internet Anda.");
            });
            
            // Update hidden input ketika provinsi dipilih
            $('#province_select').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const selectedText = selectedOption.text().trim();
                
                if (selectedText && selectedText !== 'Pilih Provinsi') {
                    $('#province').val(selectedText);
                    console.log('Province selected:', selectedText);
                } else {
                    $('#province').val('');
                }
            });
            
            // Validasi HANYA untuk form create account
            $('#createAccountForm').on('submit', function(e) {
                const province = $('#province').val();
                
                if (!province) {
                    e.preventDefault();
                    alert('Harap pilih provinsi terlebih dahulu!');
                    return false;
                }
                
                // Pastikan bukan ID (angka saja)
                if (!isNaN(province)) {
                    e.preventDefault();
                    alert('Error: Data provinsi tidak valid. Silakan refresh halaman dan coba lagi.');
                    console.error('Invalid province data - contains only numbers');
                    return false;
                }
                
                console.log('Form submitting with province:', province);
                return true;
            });
            
            // Confirmation untuk delete dan reset password
            $('form[action*="delete"]').on('submit', function(e) {
                if (!confirm('Apakah Anda yakin ingin menghapus akun staff ini?')) {
                    e.preventDefault();
                    return false;
                }
            });
            
            $('form[action*="reset"]').on('submit', function(e) {
                if (!confirm('Apakah Anda yakin ingin mereset password akun ini menjadi "password"?')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
