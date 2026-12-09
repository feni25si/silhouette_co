
@extends('layouts.app')

@section('title', 'Profil Saya | Silhouette & Co.')

@section('content')

<div class="container py-5">

    <h2>Profil Saya</h2>
    <p>Kelola informasi akun pelanggan Silhouette & Co.</p>

    <div class="card p-4 mt-4">

        <h5>Informasi Pelanggan</h5>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Masukkan nama lengkap"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Masukkan email"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone', $user->phone) }}"
                    placeholder="Masukkan nomor telepon"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea
                    name="address"
                    class="form-control"
                    rows="3"
                    placeholder="Masukkan alamat"
                    required>{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="btn btn-secondary w-100">
                Simpan Profil
            </button>
        </form>

    </div>

    <form action="{{ route('logout') }}" method="POST"
        class="mt-3"
        onsubmit="return confirm('Yakin ingin logout?')">
        @csrf

        <button type="submit" class="btn btn-outline-danger">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
        </button>
    </form>

</div>

@endsection
