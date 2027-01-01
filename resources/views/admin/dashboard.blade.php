
@extends('layouts.admin')

@section('title', 'Dashboard Admin | Silhouette & Co.')

@section('content')

<div class="mb-4">
    <p class="text-uppercase small mb-2" style="letter-spacing: 2px; color: #9b877d;">
        Silhouette & Co. Administration
    </p>

    <h2 class="admin-page-title">
        Dashboard
    </h2>

    <p class="text-muted">
        Selamat datang, {{ auth()->user()->name }}.
        Kelola aktivitas Silhouette & Co. melalui halaman ini.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 p-3">
            <div class="card-body">
                <i class="bi bi-bag-check fs-2 mb-3" style="color: #9b877d;"></i>
                <h5>Pesanan</h5>
                <p class="text-muted small">
                    Kelola pesanan pelanggan.
                </p>
                <span class="text-muted small">Segera tersedia</span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 p-3">
            <div class="card-body">
                <i class="bi bi-credit-card fs-2 mb-3" style="color: #9b877d;"></i>
                <h5>Pembayaran</h5>
                <p class="text-muted small">
                    Periksa bukti pembayaran pelanggan.
                </p>
                <span class="text-muted small">Segera tersedia</span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 p-3">
            <div class="card-body">
                <i class="bi bi-calendar-check fs-2 mb-3" style="color: #9b877d;"></i>
                <h5>Booking</h5>
                <p class="text-muted small">
                    Kelola jadwal kunjungan pelanggan.
                </p>
                <span class="text-muted small">Segera tersedia</span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 p-3">
            <div class="card-body">
                <i class="bi bi-tags fs-2 mb-3" style="color: #9b877d;"></i>
                <h5>Katalog</h5>
                <p class="text-muted small">
                    Tambah, ubah, dan kelola produk katalog.
                </p>
                <a href="{{ route('admin.catalogs.index') }}" class="btn btn-dark">
                    Kelola Katalog
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 p-3">
            <div class="card-body">
                <i class="bi bi-newspaper fs-2 mb-3" style="color: #9b877d;"></i>
                <h5>Artikel</h5>
                <p class="text-muted small">
                    Kelola artikel website.
                </p>
                <span class="text-muted small">Segera tersedia</span>
            </div>
        </div>
    </div>

</div>

@endsection
