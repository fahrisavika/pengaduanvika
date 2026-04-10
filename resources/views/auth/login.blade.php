<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pengaduan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,.06);
        }

        .btn-main {
            background: #2f4f3e;
            border: none;
            color: white;
            font-weight: 500;
        }

        .btn-main:hover {
            background: #3e6b55;
        }

        .role-option input {
            display: none;
        }

        .role-option label {
            border: 1.5px solid #dce8df;
            border-radius: 12px;
            padding: 12px;
            cursor: pointer;
            transition: .2s;
            font-weight: 500;
            background: white;
            font-size: 14px;
        }

        .role-option input:checked + label {
            border-color: #2f4f3e;
            background: #edf5f1;
            color: #2f4f3e;
        }

        .text-muted-small {
            font-size: 13px;
            color: #6b8f7b;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #dce8df;
        }

        .form-control:focus {
            border-color: #2f4f3e;
            box-shadow: 0 0 0 0.1rem rgba(47,79,62,.1);
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="card login-card">
    <div class="card-body p-4">

        <h4 class="fw-semibold text-center mb-1">Login Pengaduan</h4>
        <p class="text-center text-muted-small mb-4">
            Sistem Pengaduan Sekolah
        </p>

        <!-- ERROR -->
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- SUCCESS -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <!-- ROLE -->
            <div class="mb-3">
                <label class="form-label fw-medium">Masuk sebagai</label>
                <div class="row g-2 role-option">
                    <div class="col-6">
                        <input type="radio" name="role" id="siswa" value="siswa"
                            {{ old('role','siswa') == 'siswa' ? 'checked' : '' }}>
                        <label for="siswa" class="w-100 text-center">
                            👨‍🎓 Siswa
                        </label>
                    </div>
                    <div class="col-6">
                        <input type="radio" name="role" id="admin" value="admin"
                            {{ old('role') == 'admin' ? 'checked' : '' }}>
                        <label for="admin" class="w-100 text-center">
                            🛡️ Admin
                        </label>
                    </div>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" 
                       name="email" 
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" 
                       name="password" 
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button class="btn btn-main w-100 mt-2">
                Masuk
            </button>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted-small">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-decoration-none fw-medium" style="color:#2f4f3e;">
                    Daftar sebagai siswa
                </a>
            </small>
        </div>

    </div>
</div>

</body>
</html>