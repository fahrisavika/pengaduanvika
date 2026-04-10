<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pengaduan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
        }
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0,0,0,.08);
        }
        .form-control, .form-select {
            border-radius: 12px;
        }
        .btn-success {
            border-radius: 12px;
            padding: 10px 22px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="mb-3">
        <a href="/siswa/pengaduan" class="btn btn-outline-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4 p-md-5">

            <h4 class="fw-bold mb-4">📝 Form Pengaduan</h4>

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM --}}
            <form action="/siswa/pengaduan" method="POST" enctype="multipart/form-data">
    @csrf


                <div class="mb-3">
                    <label class="form-label">Judul Pengaduan</label>
                    <input type="text" name="judul" class="form-control"
                           placeholder="Masukkan judul pengaduan" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Fasilitas">Fasilitas</option>
                        <option value="Pelayanan">Pelayanan</option>
                        <option value="Kebersihan">Kebersihan</option>
                        <option value="Keamanan">Keamanan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Kejadian</label>
                    <input type="text" name="lokasi" class="form-control"
                           placeholder="Contoh: Ruang Kelas X" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi Pengaduan</label>
                    <textarea name="deskripsi" rows="4" class="form-control"
                              placeholder="Jelaskan pengaduan secara detail" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        📤 Kirim Pengaduan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
