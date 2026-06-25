<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Panel Kendali EWS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f4f7f6; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .sidebar { 
            width: 280px; 
            min-height: 100vh; 
            background-color: #ffffff; 
            border-right: 1px solid #e9ecef;
            position: fixed;
        }
        .sidebar-brand {
            padding: 24px 20px;
            font-weight: 800;
            color: #0d6efd;
            font-size: 1.25rem;
            border-bottom: 1px solid #f0f0f0;
            margin-bottom: 20px;
        }
        .sidebar-link { 
            color: #6c757d; 
            padding: 14px 24px; 
            text-decoration: none; 
            display: block; 
            border-radius: 0 50px 50px 0; 
            margin-right: 20px;
            margin-bottom: 5px; 
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .sidebar-link:hover, .sidebar-link.active { 
            background-color: rgba(13, 110, 253, 0.1); 
            color: #0d6efd; 
        }
        .main-content { 
            margin-left: 280px;
            padding: 40px; 
            min-height: 100vh;
        }
    </style>
</head>
<body class="d-flex">

    <div class="sidebar shadow-sm">
        <div class="sidebar-brand">
            <i class="fa-solid fa-satellite-dish me-2"></i> EWS Administrator
        </div>
        
        <a href="/admin/dashboard" class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house me-3"></i> Dasbor Utama
        </a>
        <a href="/admin/kelola-data" class="sidebar-link {{ request()->is('admin/kelola-data') ? 'active' : '' }}">
            <i class="fa-solid fa-database me-3"></i> Kelola Data Pangan
        </a>
        <a href="/admin/upload-csv" class="sidebar-link {{ request()->is('admin/upload-csv') ? 'active' : '' }}">
            <i class="fa-solid fa-file-csv me-3"></i> Tambah Dataset
        </a>
        <a href="/admin/training" class="sidebar-link {{ request()->is('admin/training*') ? 'active' : '' }}">
            <i class="fa-solid fa-brain me-3"></i> Pelatihan Model AI
        </a>
        <a href="/admin/evaluasi" class="sidebar-link {{ request()->is('admin/evaluasi') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie me-3"></i> Evaluasi Algoritma
        </a>
        
        <div class="px-4 mt-5">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-light w-100 text-start text-danger fw-bold rounded-pill px-4 py-2 shadow-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Akhiri Sesi
                </button>
            </form>
        </div>
    </div>

    <div class="main-content w-100">
        @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>