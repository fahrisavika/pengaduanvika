@extends('layouts.admin')

@section('title', 'Data Pengaduan')

@section('content')

<h4 class="mb-4">Data Pengaduan</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body table-responsive">

    <table class="table align-middle">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Foto</th> <!-- TAMBAHAN -->
            <th>Siswa</th>
            <th>Judul</th>
            <th>Deskripsi</th> <!-- TAMBAHAN -->
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
    @forelse ($pengaduan as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->created_at->format('d M Y') }}</td>

            <!-- FOTO -->
            <td>
                @if($item->foto)
                    <img src="{{ asset('storage/'.$item->foto) }}"
                         width="70"
                         class="rounded shadow-sm">
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>

            <td>{{ $item->user->name ?? '-' }}</td>

            <td>{{ $item->judul }}</td>

            <!-- DESKRIPSI -->
            <td style="max-width:200px;">
                {{ \Illuminate\Support\Str::limit($item->deskripsi, 60) }}
            </td>

            <!-- STATUS -->
            <td>
                @if($item->status == 'menunggu')
                    <span class="badge bg-warning text-dark">Menunggu</span>
                @elseif($item->status == 'proses')
                    <span class="badge bg-primary">Proses</span>
                @else
                    <span class="badge bg-success">Selesai</span>
                @endif
            </td>

            <td>
                <a href="{{ route('admin.pengaduan.show', $item->id) }}"
                   class="btn btn-sm btn-primary">
                   Detail
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center text-muted">
                Belum ada pengaduan
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
    </div>
</div>

@endsection