@extends('layouts.siswa')

@section('title', 'Pengaduan Saya')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h4 class="fw-bold">Pengaduan Saya</h4>
        <small class="text-muted">
            Kelola dan pantau semua laporan kamu di sini
        </small>
    </div>

    <!-- ALERT -->
    <div class="alert alert-success">
        Selamat datang 👋
    </div>

    <!-- CARD TABLE -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 table-responsive">

            <table class="table align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($pengaduan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->judul }}</td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $item->kategori }}
                            </span>
                        </td>

                        <td>{{ $item->lokasi }}</td>

                        <td style="max-width:200px">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 40) }}
                        </td>

                        <!-- STATUS -->
                        <td>
                            @if($item->status == 'menunggu')
                                <span class="badge bg-secondary">Menunggu</span>
                            @elseif($item->status == 'proses')
                                <span class="badge bg-warning text-dark">Proses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>

                        <!-- FOTO -->
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('uploads/'.$item->foto) }}"
                                     width="60"
                                     class="rounded shadow-sm">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <!-- AKSI -->
                        <td>
                            <a href="{{ route('siswa.pengaduan.show', $item->id) }}"
                               class="btn btn-sm btn-info">
                                🔍
                            </a>

                            <form action="{{ route('siswa.pengaduan.delete', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    🗑
                                </button>
                            </form>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada pengaduan
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection