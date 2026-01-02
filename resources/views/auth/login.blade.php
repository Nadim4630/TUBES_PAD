<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KOMA Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; min-height: 100vh; background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)), url('https://lh3.googleusercontent.com/aida-public/AB6AXuAbHRKREcRiyZrZEVEF6j8mdRBKdemoV7bC_NuOOZ4a9MAEpeUM_pri5CUG2q3kmL_QUIy8wn9ZSuNlw7L0wY1s1B7-RJwuNJ7iG2LWjYvO9VBjflnAZRk-9fs0y0pJu6RjlDh5Nt61H7SPrtnLDgG3gabGvWyHf_vz_lVLPCvycaJL0rm89rytV0oK3UpTapOxTUn7eUdPXNgh7mpXa98m8YfIlgUxtyetQzQClrhKm-lKPWjs94qsmgN5H56vChhsvvg9KkyUCZE') center center / cover no-repeat fixed; display: flex; align-items: center; }
        .login-card { max-width: 420px; margin: 8vh auto; background: rgba(255,255,255,0.92); border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; backdrop-filter: saturate(120%) blur(2px); }
        .brand { display:flex; align-items:center; gap:12px; margin-bottom: 16px; }
        .logo-box { width:40px; height:40px; border-radius:8px; background: rgba(19,91,236,0.1); color:#135bec; display:flex; align-items:center; justify-content:center; font-weight:700; }
        .btn-primary { background:#135bec; border-color:#135bec; }
        .btn-primary:hover { background:#114ec4; border-color:#114ec4; }
    </style>
    <link rel="icon" href="data:,">
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <div class="logo-box">K</div>
            <div>
                <div style="font-weight:700;">KOMA</div>
                <div style="color:#64748b; font-size:12px; letter-spacing:0.08em;">MANAGEMENT</div>
            </div>
        </div>
        <h4 style="font-weight:700; margin: 0 0 8px;">Masuk</h4>
        <p style="color:#64748b; margin-bottom: 16px;">Silakan masuk untuk melanjutkan</p>
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
