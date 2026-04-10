<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        .card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }

        .page-title {
            font-size: 22px;
            font-weight: 600;
        }

        .label {
            font-size: 13px;
            color: #6b7280;
        }

        .value {
            font-size: 15px;
            font-weight: 500;
        }

        .badge-soft {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-menunggu {
            background: #eef2ff;
            color: #4f46e5;
        }

        .badge-proses {
            background: #fff7ed;
            color: #f97316;
        }

        .badge-selesai {
            background: #ecfdf5;
            color: #059669;
        }

        .img-preview {
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            border-radius: 16px;
            background: #f3f4f6;
        }

        .btn-soft {
            background: #f1f5f9;
            border: none;
            color: #1e293b;
            border-radius: 12px;
        }

        .btn-soft:hover {
            background: #e2e8f0;
        }

        .admin-box {
            background: #ecfdf5;
            border-left: 5px solid #10b981;
            padding: 20px;
            border-radius: 14px;
            color: #065f46;
            line-height: 1.7;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <a href="/siswa/pengaduan" class="text-decoration-none text-muted mb-4 d-inline-block">
                ← Kembali
            </a>

            <div class="card">
                <div class="card-body p-4 p-md-5">

                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="page-title">Detail Pengaduan</div>

                        <span class="badge-soft
                            {{ $pengaduan->status == 'menunggu' ? 'badge-menunggu' :
                               ($pengaduan->status == 'proses' ? 'badge-proses' : 'badge-selesai') }}">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>

                    <!-- Judul -->
                    <div class="mb-3">
                        <div class="label mb-1">Judul</div>
                        <div class="value">{{ $pengaduan->judul }}</div>
                    </div>

                    <!-- Kategori & Lokasi -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="label mb-1">Kategori</div>
                            <div class="value">{{ $pengaduan->kategori }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="label mb-1">Lokasi</div>
                            <div class="value">{{ $pengaduan->lokasi }}</div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <div class="label mb-1">Deskripsi</div>
                        <div class="value" style="line-height:1.7">
                            {{ $pengaduan->deskripsi }}
                        </div>
                    </div>

                    <!-- Foto -->
                    <div class="mb-4">
                        <div class="label mb-2">Foto</div>
                        @if ($pengaduan->foto)
                            <img src="{{ asset('uploads/'.$pengaduan->foto) }}" class="img-preview">
                        @else
                            <div class="text-muted">Tidak ada foto</div>
                        @endif
                    </div>

                    <!-- Tanggapan Admin -->
                    @if($pengaduan->tanggapan_admin)
                        <div class="mb-4">
                            <div class="label mb-2">Tanggapan Admin</div>
                            <div class="admin-box">
                                {{ $pengaduan->tanggapan_admin }}
                            </div>
                        </div>
                    @endif

                    <!-- Tombol -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/siswa/pengaduan" class="btn btn-soft px-4">
                            Kembali
                        </a>

                        <a href="/siswa/pengaduan/delete/{{ $pengaduan->id }}"
                           onclick="return confirm('Hapus pengaduan ini?')"
                           class="btn btn-outline-danger px-4 rounded-3">
                            Hapus
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
