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
        }
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }
        .label {
            font-size: 13px;
            color: #6b7280;
        }
        .value {
            font-size: 15px;
            font-weight: 500;
            color: #111827;
        }
        .img-preview {
            width: 100%;
            max-height: 320px;
            object-fit: cover;
            border-radius: 14px;
            background: #e5e7eb;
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
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

           <a href="{{ route('admin.pengaduan.index') }}" 
   class="text-decoration-none text-muted mb-3 d-inline-block">
    ← Kembali ke Data Pengaduan
</a>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body p-4 p-md-5">

                    <!-- HEADER -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-semibold mb-0">Detail Pengaduan</h4>

                        <span class="badge-soft
                            {{ $pengaduan->status == 'menunggu' ? 'badge-menunggu' :
                               ($pengaduan->status == 'proses' ? 'badge-proses' : 'badge-selesai') }}">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>

                    <!-- IDENTITAS -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="label mb-1">Nama Pelapor</div>
                            <div class="value">{{ $pengaduan->user->name ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="label mb-1">Tanggal</div>
                            <div class="value">{{ $pengaduan->created_at->format('d M Y') }}</div>
                        </div>
                    </div>

                    <!-- DETAIL -->
                    <div class="mb-3">
                        <div class="label mb-1">Judul</div>
                        <div class="value">{{ $pengaduan->judul }}</div>
                    </div>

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

                    <div class="mb-4">
                        <div class="label mb-1">Deskripsi</div>
                        <div class="value" style="line-height:1.7">
                            {{ $pengaduan->deskripsi }}
                        </div>
                    </div>

                    <!-- FOTO -->
                    <div class="mb-4">
                        <div class="label mb-2">Foto</div>
                        @if($pengaduan->foto)
                            <img src="{{ asset('uploads/'.$pengaduan->foto) }}" class="img-preview">
                        @else
                            <div class="text-muted">Tidak ada foto</div>
                        @endif
                    </div>

                    <hr>

                    <!-- FORM TANGGAPAN ADMIN -->
                   <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="label mb-1">Status Pengaduan</label>
                            <select name="status" class="form-select">
                                <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="label mb-1">Tanggapan Admin</label>
                            <textarea name="tanggapan_admin" rows="4" class="form-control"
                                      placeholder="Tulis tanggapan admin...">{{ $pengaduan->tanggapan_admin }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.pengaduan.index') }}" 
   class="btn btn-outline-secondary px-4">
    Kembali
</a>
                            <button type="submit" class="btn btn-primary px-4">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
