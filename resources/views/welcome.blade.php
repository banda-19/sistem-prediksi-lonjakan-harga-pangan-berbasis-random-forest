<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Prediksi Lonjakan Harga Pangan | Cerdas & Terintegrasi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #ffffff; 
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }
        
        .navbar-custom {
            padding: 1.5rem 0;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(241, 245, 249, 0.8);
        }
        .navbar-brand { font-weight: 800; letter-spacing: -0.5px; color: #0d6efd !important; }

        .hero-section {
            padding: 120px 0 100px;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-title {
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -1px;
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        .hero-subtitle {
            font-size: 1.15rem;
            color: #64748b;
            font-weight: 400;
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }
        
        .btn-primary-custom {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 16px 32px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(13, 110, 253, 0.1), 0 2px 4px -1px rgba(13, 110, 253, 0.06);
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary-custom:hover {
            background-color: #0b5ed7;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.2), 0 4px 6px -2px rgba(13, 110, 253, 0.1);
        }

        .feature-section { padding: 80px 0; }
        .feature-card {
            border: 1px solid #f1f5f9;
            border-radius: 20px;
            padding: 40px 30px;
            height: 100%;
            transition: all 0.4s ease;
            background-color: #ffffff;
        }
        .feature-card:hover {
            border-color: #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            transform: translateY(-5px);
        }
        .icon-box {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }
        .icon-blue { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
        .icon-green { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
        .icon-purple { background-color: rgba(111, 66, 193, 0.1); color: #6f42c1; }

        .feature-title { font-weight: 700; color: #1e293b; margin-bottom: 1rem; font-size: 1.25rem; }
        .feature-desc { color: #64748b; line-height: 1.6; font-size: 0.95rem; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fa-solid fa-microchip me-2"></i> Sistem Prediksi Lonjakan Harga Pangan
            </a>
        </div>
    </nav>

    <section class="hero-section text-center text-md-start">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 mb-4 fw-semibold tracking-wide">
                        <i class="fa-solid fa-robot me-1"></i> Didukung AI Random Forest
                    </span>
                    <h1 class="hero-title">Sistem Cerdas<br><span class="text-primary">Prediksi Harga Pangan</span></h1>
                    <p class="hero-subtitle">Pantau pergerakan harga bahan pokok dengan mudah. Kami menggunakan otomatisasi AI untuk membantu Anda mendeteksi potensi lonjakan harga sejak dini melalui integrasi digital yang sangat mutakhir.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="/ews" class="btn-primary-custom text-center">
                            Akses Dasbor Utama <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-4 bg-white rounded-4 shadow-lg border border-light position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <div class="d-flex gap-2">
                                <div class="rounded-circle bg-danger" style="width: 12px; height: 12px;"></div>
                                <div class="rounded-circle bg-warning" style="width: 12px; height: 12px;"></div>
                                <div class="rounded-circle bg-success" style="width: 12px; height: 12px;"></div>
                            </div>
                            <span class="text-secondary small fw-medium">Sistem Pemantauan</span>
                        </div>
                        <div class="bg-light rounded-3 p-4 mb-3 d-flex align-items-center">
                            <i class="fa-solid fa-chart-line fa-3x text-primary opacity-50 me-4"></i>
                            <div>
                                <div class="bg-secondary bg-opacity-25 rounded mb-2" style="height: 10px; width: 150px;"></div>
                                <div class="bg-secondary bg-opacity-10 rounded" style="height: 8px; width: 100px;"></div>
                            </div>
                        </div>
                        <div class="bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3 p-3 text-center">
                            <span class="text-danger fw-bold small"><i class="fa-solid fa-triangle-exclamation me-1"></i> AWAS: POTENSI HARGA NAIK BESOK</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="feature-section bg-white">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <h2 class="fw-bold text-dark mb-3">Keunggulan Integrasi Digital</h2>
                <p class="text-secondary">Ekosistem prediksi yang dirancang untuk mempermudah visibilitas pergerakan komoditas.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box icon-blue">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <h3 class="feature-title">Analisis Pintar AI</h3>
                        <p class="feature-desc">Membaca pola harga masa lalu menggunakan otomatisasi algoritma cerdas, sehingga memberikan proyeksi yang akurat mengenai arah pergerakan pasar ke depannya.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box icon-green">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <h3 class="feature-title">Alarm Peringatan Dini</h3>
                        <p class="feature-desc">Sistem akan langsung mendistribusikan notifikasi peringatan jika terdapat potensi lonjakan, memungkinkan persiapan mitigasi jauh sebelum kejadian berlangsung.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box icon-purple">
                            <i class="fa-solid fa-chart-area"></i>
                        </div>
                        <h3 class="feature-title">Grafik Visual Interaktif</h3>
                        <p class="feature-desc">Mengevaluasi fluktuasi harga melalui antarmuka grafik terstruktur, dilengkapi dengan rangkuman kesimpulan komputasi yang dihasilkan secara otomatis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 border-top text-center bg-light">
        <div class="container">
            <p class="mb-0 text-secondary small fw-medium">&copy; {{ date('Y') }} - Otomatisasi Prediksi Harga Pangan</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>