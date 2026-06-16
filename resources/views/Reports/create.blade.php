<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Buat Laporan Keluhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container {
            max-width: 800px;
            background: white;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            border: 1px solid #E0E0E0;
        }

        h1 {
            color: var(--dark-text);
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .form-label {
            color: var(--dark-text);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #E0E0E0;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(66, 212, 180, 0.1);
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            transition: all 0.3s ease;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(66, 212, 180, 0.3);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }
            
            .container {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1><i class="fas fa-file-edit me-2"></i>Formulir Laporan Keluhan</h1>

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

        <form id="reportForm" action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="province" class="form-label">Provinsi</label>
                    <select id="province_select" class="form-select" required>
                        <option value="">Pilih Provinsi</option>
                    </select>
                    <input type="hidden" id="province" name="province">
                </div>

                <div class="col-md-6">
                    <label for="regency" class="form-label">Kota/Kabupaten</label>
                    <select id="regency_select" class="form-select" required>
                        <option value="">Pilih Kota/Kabupaten</option>
                    </select>
                    <input type="hidden" id="regency" name="regency">
                </div>

                <div class="col-md-6">
                    <label for="subdistrict" class="form-label">Kecamatan</label>
                    <select id="subdistrict_select" class="form-select" required>
                        <option value="">Pilih Kecamatan</option>
                    </select>
                    <input type="hidden" id="subdistrict" name="subdistrict">
                </div>

                <div class="col-md-6">
                    <label for="village" class="form-label">Kelurahan</label>
                    <select id="village_select" class="form-select" required>
                        <option value="">Pilih Kelurahan</option>
                    </select>
                    <input type="hidden" id="village" name="village">
                </div>

                <div class="col-md-6">
                    <label for="type" class="form-label">Tipe Keluhan</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Pilih Tipe</option>
                        <option value="KEJAHATAN">Kejahatan</option>
                        <option value="PEMBANGUNAN">Pembangunan</option>
                        <option value="SOSIAL">Sosial</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="image" class="form-label">Bukti Gambar (Opsional)</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                </div>

                <div class="col-md-12">
                    <label for="description" class="form-label">Detail Keluhan</label>
                    <textarea id="description" name="description" class="form-control" rows="4"
                        placeholder="Jelaskan keluhan Anda" required></textarea>
                </div>

                <div class="col-md-12">
                    <div class="form-check">
                        <input type="checkbox" id="statement" name="statement" class="form-check-input" required>
                        <label for="statement" class="form-check-label">Saya menyatakan bahwa keluhan ini benar dan berdasarkan fakta.</label>
                    </div>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Kirim Keluhan</button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('Form loaded - Region selector initialized');
            
            // Load provinces
            $.ajax({
                url: 'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json',
                method: 'GET',
                success: function(data) {
                    data.forEach(function(province) {
                        $('#province_select').append(
                            `<option value="${province.id}" data-name="${province.name}">${province.name}</option>`);
                    });
                    console.log('Provinces loaded:', data.length);
                },
                error: function() {
                    alert('Gagal memuat data provinsi. Periksa koneksi internet Anda.');
                }
            });

            // Update hidden input when province selected
            $('#province_select').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const selectedText = selectedOption.text().trim();
                const provinceId = $(this).val();
                
                if (selectedText && selectedText !== 'Pilih Provinsi') {
                    $('#province').val(selectedText);
                    console.log('Province selected:', selectedText, '| ID:', provinceId);
                } else {
                    $('#province').val('');
                }
                
                $('#regency_select').empty().append('<option value="">Pilih Kota/Kabupaten</option>');
                $('#subdistrict_select, #village_select').empty().append('<option value="">Pilih...</option>');
                $('#regency, #subdistrict, #village').val('');

                if (provinceId) {
                    $.ajax({
                        url: `https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`,
                        method: 'GET',
                        success: function(data) {
                            data.forEach(function(regency) {
                                $('#regency_select').append(
                                    `<option value="${regency.id}" data-name="${regency.name}">${regency.name}</option>`
                                );
                            });
                            console.log('Regencies loaded:', data.length);
                        }
                    });
                }
            });

            // Update hidden input when regency selected
            $('#regency_select').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const selectedText = selectedOption.text().trim();
                const regencyId = $(this).val();
                
                if (selectedText && selectedText !== 'Pilih Kota/Kabupaten') {
                    $('#regency').val(selectedText);
                    console.log('Regency selected:', selectedText, '| ID:', regencyId);
                } else {
                    $('#regency').val('');
                }
                
                $('#subdistrict_select').empty().append('<option value="">Pilih Kecamatan</option>');
                $('#village_select').empty().append('<option value="">Pilih...</option>');
                $('#subdistrict, #village').val('');

                if (regencyId) {
                    $.ajax({
                        url: `https://www.emsifa.com/api-wilayah-indonesia/api/districts/${regencyId}.json`,
                        method: 'GET',
                        success: function(data) {
                            data.forEach(function(subdistrict) {
                                $('#subdistrict_select').append(
                                    `<option value="${subdistrict.id}" data-name="${subdistrict.name}">${subdistrict.name}</option>`
                                );
                            });
                            console.log('Subdistricts loaded:', data.length);
                        }
                    });
                }
            });  
            
            // Update hidden input when subdistrict selected
            $('#subdistrict_select').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const selectedText = selectedOption.text().trim();
                const subdistrictId = $(this).val();
                
                if (selectedText && selectedText !== 'Pilih Kecamatan') {
                    $('#subdistrict').val(selectedText);
                    console.log('Subdistrict selected:', selectedText, '| ID:', subdistrictId);
                } else {
                    $('#subdistrict').val('');
                }
                
                $('#village_select').empty().append('<option value="">Pilih Kelurahan</option>');
                $('#village').val('');

                if (subdistrictId) {
                    $.ajax({
                        url: `https://www.emsifa.com/api-wilayah-indonesia/api/villages/${subdistrictId}.json`,
                        method: 'GET',
                        success: function(data) {
                            data.forEach(function(village) {
                                $('#village_select').append(
                                    `<option value="${village.id}" data-name="${village.name}">${village.name}</option>`
                                );
                            });
                            console.log('Villages loaded:', data.length);
                        }
                    });
                }
            });

            // Update hidden input when village selected
            $('#village_select').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const selectedText = selectedOption.text().trim();
                
                if (selectedText && selectedText !== 'Pilih Kelurahan') {
                    $('#village').val(selectedText);
                    console.log('Village selected:', selectedText);
                } else {
                    $('#village').val('');
                }
            });

            // Validasi form sebelum submit
            $('#reportForm').on('submit', function(e) {
                const province = $('#province').val();
                const regency = $('#regency').val();
                const subdistrict = $('#subdistrict').val();
                const village = $('#village').val();
                
                console.log('Form submitting with:');
                console.log('Province:', province);
                console.log('Regency:', regency);
                console.log('Subdistrict:', subdistrict);
                console.log('Village:', village);
                
                // Cek apakah hidden inputs terisi dengan NAMA (bukan angka)
                if (!province || !regency || !subdistrict || !village) {
                    e.preventDefault();
                    alert('Harap pilih Provinsi, Kota, Kecamatan, dan Kelurahan terlebih dahulu!');
                    return false;
                }
                
                // Validasi tambahan: pastikan bukan angka saja (ID)
                if (!isNaN(province) || !isNaN(regency) || !isNaN(subdistrict) || !isNaN(village)) {
                    e.preventDefault();
                    alert('Error: Data wilayah tidak valid. Silakan refresh halaman dan coba lagi.');
                    console.error('Invalid region data detected - contains only numbers');
                    return false;
                }
                
                return true;
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
