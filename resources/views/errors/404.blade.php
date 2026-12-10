<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | EduSmart AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #F3F4F6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .error-card {
            background: #fff;
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,.05);
            text-align: center;
            max-width: 500px;
        }
        .error-icon {
            font-size: 5rem;
            color: #2563EB;
            margin-bottom: 1rem;
        }
        h1 { font-weight: 800; color: #172554; font-size: 3rem; margin: 0; }
        h2 { font-weight: 600; color: #172554; font-size: 1.2rem; margin-bottom: 1rem; }
        p { color: #6b7280; margin-bottom: 2rem; }
        .btn-edu {
            background: #2563EB; color: #fff; padding: .75rem 1.5rem; 
            border-radius: .5rem; font-weight: 600; text-decoration: none;
            transition: background .2s;
        }
        .btn-edu:hover { background: #1d4ed8; color: #fff; }
    </style>
</head>
<body>
    <div class="error-card">
        <i class="bi bi-compass error-icon"></i>
        <h1>404</h1>
        <h2>Halaman Tidak Ditemukan</h2>
        <p>Maaf, halaman yang Anda cari tidak ada, telah dihapus, atau Anda salah memasukkan URL.</p>
        
        @auth
            <a href="{{ url('/') }}" class="btn-edu">
                <i class="bi bi-house-door-fill me-2"></i> Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-edu">
                <i class="bi bi-box-arrow-in-right me-2"></i> Ke Halaman Login
            </a>
        @endauth
    </div>
</body>
</html>