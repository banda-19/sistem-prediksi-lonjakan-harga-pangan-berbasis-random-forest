<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - EWS Pangan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            min-height: 100vh;
        }
        
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 2.5rem;
            border: 1px solid #f0f0f0;
        }
        
        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        
        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }
        
        .btn-login {
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            
            @if(session('error')) 
            <div class="alert alert-danger border-0 border-start border-danger border-4 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> 
                <span class="small fw-medium">{{ session('error') }}</span>
            </div> 
            @endif
            
            @if(session('success_only')) 
            <div class="alert alert-success border-0 border-start border-success border-4 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                <i class="fa-solid fa-check-circle me-2"></i> 
                <span class="small fw-medium">{{ session('success_only') }}</span>
            </div> 
            @endif
            
            <div class="login-card">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary d-inline-flex justify-content-center align-items-center rounded-circle mb-3" style="width: 64px; height: 64px;">
                        <i class="fa-solid fa-user-shield fa-2x"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Login Administrator</h4>
                    <p class="text-secondary small">Silakan masuk dengan akun Anda.</p>
                </div>
                
                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="text-secondary small fw-bold mb-2">Email</label>
                        <input type="email" name="email" class="form-control form-control-custom w-100" placeholder="Masukkan email" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="text-secondary small fw-bold mb-2">Password</label>
                        <input type="password" name="password" class="form-control form-control-custom w-100" placeholder="Masukkan password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-login w-100">
                        Masuk
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>