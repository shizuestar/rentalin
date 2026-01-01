<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rentalin - Sistem Keuangan Rental Internal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            overflow: hidden; /* Mencegah scroll */
        }

        .bg-gradient-custom {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .btn-login {
            background-color: #ffffff;
            color: #1e3a8a;
            font-weight: 600;
            padding: 12px 35px;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-login:hover {
            background-color: #f8fafc;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            color: #1e3a8a;
        }

        .app-logo {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 0.5rem;
        }

        .feature-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Responsivitas untuk layar kecil */
        @media (max-width: 768px) {
            .glass-card {
                padding: 2rem;
                margin: 1rem;
                text-align: center;
            }
            .app-logo { font-size: 2.2rem; }
            body { overflow-y: auto; } /* Allow scroll only on small mobile if content overflows */
        }
    </style>
</head>
<body>

    <div class="bg-gradient-custom">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="glass-card">
                        <span class="feature-badge mb-3 d-inline-block">Internal Corporate Solution</span>
                        <h1 class="app-logo">RENTALIN<span class="text-info">.</span></h1>
                        <p class="lead mb-4 opacity-75">
                            Sistem terintegrasi untuk manajemen armada dan pencatatan keuangan real-time. 
                            Optimalkan efisiensi operasional internal perusahaan dalam satu dashboard.
                        </p>
                        
                        <div class="row g-3 mb-5 d-none d-md-flex">
                            <div class="col-4">
                                <small class="d-block opacity-50">Fleet Tracking</small>
                                <strong>Automated</strong>
                            </div>
                            <div class="col-4">
                                <small class="d-block opacity-50">Financial Report</small>
                                <strong>Precise</strong>
                            </div>
                            <div class="col-4">
                                <small class="d-block opacity-50">Internal Audit</small>
                                <strong>Ready</strong>
                            </div>
                        </div>

                        <div class="mt-2">
                            <a href="{{ route('login') }}" class="btn-login">
                                Masuk ke Dashboard
                            </a>
                        </div>
                    </div>
                    
                    <p class="mt-4 opacity-50" style="font-size: 0.8rem;">
                        &copy; {{ date('Y') }} PT. Nama Perusahaan Anda. Dashboard Internal V1.0
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>