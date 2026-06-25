<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Integrasi Digital EWS - @yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* Tipografi dan Latar Belakang */
        body { 
            background-color: #f4f6f9; 
            font-family: 'Inter', sans-serif; 
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Elemen Kartu Global */
        .card { 
            border: none; 
            border-radius: 16px; 
        }
        
        /* Modifikasi Navbar Elegant White */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        
        .navbar-brand { 
            font-weight: 800; 
            letter-spacing: 0.5px; 
            color: #0d6efd !important;
            font-size: 1.25rem;
        }
        
        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            padding-x: 1rem;
            transition: all 0.2s ease-in-out;
        }
        
        .nav-link:hover {
            color: #0d6efd !important;
        }
        
        /* Indikator Menu Aktif yang Modern */
        .nav-link.active { 
            color: #0d6efd !important; 
            font-weight: 600; 
            border-bottom: 3px solid #0d6efd; 
            padding-bottom: 6px;
        }

        /* Modifikasi Footer */
        footer {
            background-color: transparent !important;
            border-top: none !important;
        }
    </style>
    @yield('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/ews">
            <i class="fa-solid fa-microchip me-2"></i> PREDIKSI LONJAKAN HARGA PANGAN 
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fa-solid fa-bars text-secondary"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('ews') ? 'active' : '' }}" href="/ews">
                        <i class="fa-solid fa-gauge-high me-1"></i> Dasbor Utama
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('ews/grafik') ? 'active' : '' }}" href="/ews/grafik">
                        <i class="fa-solid fa-chart-area me-1"></i> Visualisasi Tren
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container">
    @yield('content')
</main>

<footer class="mt-5 py-4 text-center text-muted">
    <div class="container small fw-medium">
        &copy; {{ date('Y') }} - Otomatisasi Prediksi Harga Pangan berbasis Algoritma Random Forest
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>