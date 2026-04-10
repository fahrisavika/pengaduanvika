@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid py-4">

    <h4 class="fw-bold mb-4">Dashboard Admin</h4>

    <div class="row g-4">

        <!-- Total Pengaduan -->
        <div class="col-md-3">
            <div class="card border-0 shadow rounded-4 bg-primary text-white">
                <div class="card-body">
                    <p class="mb-1">Total Pengaduan</p>
                    <h2 class="fw-bold">{{ $total ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="col-md-3">
            <div class="card border-0 shadow rounded-4 bg-warning text-dark">
                <div class="card-body">
                    <p class="mb-1">Menunggu</p>
                    <h2 class="fw-bold">{{ $menunggu ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Diproses -->
        <div class="col-md-3">
            <div class="card border-0 shadow rounded-4 bg-info text-white">
                <div class="card-body">
                    <p class="mb-1">Diproses</p>
                    <h2 class="fw-bold">{{ $diproses ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-md-3">
            <div class="card border-0 shadow rounded-4 bg-success text-white">
                <div class="card-body">
                    <p class="mb-1">Selesai</p>
                    <h2 class="fw-bold">{{ $selesai ?? 0 }}</h2>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection