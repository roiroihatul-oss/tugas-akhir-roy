<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sinau Aksara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Sans+Javanese&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa; /* Sama dengan Home */
        }
        .aksara-font {
            font-family: 'Noto Sans Javanese', serif;
            font-weight: bold;
        }
        .bg-hero-gradient {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        }
        .sidebar {
            min-height: 100vh;
            background: white;
            border-right: 1px solid #e3e6f0;
        }
        .nav-link {
            color: #636e72;
            font-weight: 600;
            padding: 14px 20px;
            border-radius: 12px;
            margin: 5px 15px;
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, rgba(106, 17, 203, 0.1) 0%, rgba(37, 117, 252, 0.1) 100%);
            color: #6a11cb;
        }

        .card-menu {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px; 
        }
        .card-menu:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .btn-gradient-primary {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border: none;
            transition: opacity 0.3s;
        }
        .btn-gradient-primary:hover {
            color: white;
            opacity: 0.9;
        }
        .btn-outline-custom {
            border: 2px solid #6a11cb;
            color: #6a11cb;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-outline-custom:hover {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border-color: transparent;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <nav class="col-md-3 col-lg-2 d-none d-md-block sidebar p-0 shadow-sm">
            <div class="pt-4 px-3 text-center mb-4">
                <h2 class="fs-4 mb-0 fw-bold text-dark">ꦱꦶꦤꦿꦸꦵꦗꦿꦠꦿ</h2>
                <span class="badge bg-hero-gradient rounded-pill px-3 mt-2 small">Panel Admin</span>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#"><i class="fas fa-chart-pie me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-book-open me-2"></i> Data Materi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-tasks me-2"></i> Bank Kuis</a>
                </li>
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Halo Admin</h2>
                    <p class="text-muted small mb-0">Kelola aplikasi pembelajaran interaktif Sinau Aksara.</p>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-custom rounded-pill px-4 shadow-sm">
                        <i class="fas fa-house me-2"></i>Kembali ke Home
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger fw-bold rounded-pill px-4 shadow-sm">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-5">
                
                <div class="col-md-6">
                    <div class="card card-menu bg-hero-gradient text-white p-4 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center p-0">
                            <div>
                                <p class="text-uppercase tracking-wider small opacity-75 mb-1 fw-semibold">Total Materi Aksara</p>
                                <h2 class="fw-bold mb-0" style="font-size: 2rem;">{{ $totalMateri }} Data</h2>
                            </div>
                            <div class="opacity-50">
                                <i class="fas fa-book-bookmark fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-menu text-white p-4 shadow-sm" style="background: linear-gradient(135deg, #2575fc 0%, #1ad1d5 100%);">
                        <div class="card-body d-flex justify-content-between align-items-center p-0">
                            <div>
                                <p class="text-uppercase tracking-wider small opacity-75 mb-1 fw-semibold">Total Bank Soal</p>
                                <h2 class="fw-bold mb-0" style="font-size: 2rem;">{{ $totalKuis }} Soal</h2>
                            </div>
                            <div class="opacity-50">
                                <i class="fas fa-gamepad fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card card-menu bg-white p-4 shadow-sm">
                <h5 class="fw-bold text-dark mb-3"><i class="fas fa-sliders-h text-primary me-2"></i>Menu Pintasan Manajemen</h5>
                <p class="text-muted small">Fitur di bawah ini siap dihubungkan ke fungsi pengelolaan (CRUD) basis data.</p>
                
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <button class="btn btn-light border w-100 py-3 fw-bold text-start text-dark" style="cursor: not-allowed; opacity: 0.7; border-radius: 12px;">
                            <i class="fas fa-edit text-purple me-2" style="color: #6a11cb;"></i> Atur Materi Carakan & Sandhangan
                        </button>
                    </div>
                    <div class="col-sm-6">
                        <button class="btn btn-light border w-100 py-3 fw-bold text-start text-dark" style="cursor: not-allowed; opacity: 0.7; border-radius: 12px;">
                            <i class="fas fa-plus-circle text-primary me-2"></i> Tambah Pertanyaan Kuis Baru
                        </button>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<footer class="bg-white text-center py-3 border-top mt-5 text-muted small">
    &copy; 2026 Sinau Aksara &bull; Universitas Ma'arif Nahdlatul Ulama Kebumen.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>