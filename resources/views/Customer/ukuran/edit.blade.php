@extends('layouts.app')

@section('title', 'Edit Profil Ukuran | Silhouette & Co.')

@section('content')

@php
    $measurementFields = [
        'lingkar_dada' => 'Lingkar Dada',
        'lingkar_pinggang' => 'Lingkar Pinggang',
        'lingkar_pinggul' => 'Lingkar Pinggul',
        'tinggi_pinggul' => 'Tinggi Pinggul',
        'lebar_bahu' => 'Lebar Bahu',
        'panjang_badan' => 'Panjang Badan',
        'panjang_muka' => 'Panjang Muka',
        'panjang_punggung' => 'Panjang Punggung',
        'panjang_dress' => 'Panjang Dress',
        'lingkar_pisak' => 'Lingkar Pisak',
        'lingkar_bawah_celana' => 'Lingkar Ujung Bawah Celana',
        'lingkar_paha' => 'Lingkar Paha',
        'panjang_bawahan' => 'Panjang Bawahan',
        'lingkar_ketiak' => 'Lingkar Ketiak',
        'panjang_lengan' => 'Panjang Lengan',
        'lingkar_lengan_atas' => 'Lingkar Lengan Atas',
        'lingkar_pergelangan_tangan' => 'Lingkar Pergelangan Tangan',
        'lingkar_leher' => 'Lingkar Leher',
        'tinggi_puncak_dada' => 'Tinggi Puncak Dada',
        'jarak_puncak_dada' => 'Jarak Puncak Dada',
    ];

    $measurementGuides = [
        'lingkar_dada' => [
            'image' => 'Ilustrasi Pengukuran Lingkar Dada Pastel.png',
            'description' => 'Lingkarkan pita ukur pada bagian dada yang paling penuh. Pastikan pita lurus mengelilingi tubuh dan tidak terlalu ketat.',
            'placeholder' => '90',
        ],
        'lingkar_pinggang' => [
            'image' => 'Panduan Mengukur Lingkar Pinggang.png',
            'description' => 'Lingkarkan pita ukur pada bagian pinggang paling ramping. Pastikan pita lurus mengelilingi pinggang dan tidak terlalu ketat.',
            'placeholder' => '70',
        ],
        'lingkar_pinggul' => [
            'image' => 'Mengukur Lingkar Pinggul dengan Pita Kuning.png',
            'description' => 'Lingkarkan pita ukur pada bagian pinggul dan bokong yang paling lebar. Pastikan pita ukur melingkar lurus dan tidak terlalu ketat.',
            'placeholder' => '100',
        ],
        'tinggi_pinggul' => [
            'image' => 'Ilustrasi Mengukur Tinggi Pinggul.png',
            'description' => 'Ukur jarak dari garis pinggang hingga bagian pinggul yang paling lebar.',
            'placeholder' => '10',
        ],
        'lebar_bahu' => [
            'image' => 'Ilustrasi Mengukur Lebar Bahu.png',
            'description' => 'Ukur dari belakang tubuh dalam keadaan tegap. Tarik pita dari ujung bahu kiri melewati tengkuk leher ke kanan.',
            'placeholder' => '40',
        ],
        'panjang_badan' => [
            'image' => 'Panduan Mengukur Panjang Tubuh Berdiri.png',
            'description' => 'Ukur dari titik bahu dekat leher hingga batas pinggang atau panjang badan yang diinginkan.',
            'placeholder' => '60',
        ],
        'panjang_muka' => [
            'image' => 'Depan Tubuh.png',
            'description' => 'Ukur dari lekuk leher di tengah muka lurus ke bawah hingga batas pinggang.',
            'placeholder' => '40',
        ],
        'panjang_punggung' => [
            'image' => 'Panjang Punggung.png',
            'description' => 'Ukur dari pangkal leher belakang (tengkuk) lurus ke bawah hingga batas pinggang belakang.',
            'placeholder' => '40',
        ],
        'panjang_dress' => [
            'image' => 'Panduan Mengukur Panjang Gaun.png',
            'description' => 'Ukur dari titik bahu dekat leher hingga panjang dress yang diinginkan, misalnya selutut atau semata kaki.',
            'placeholder' => '120',
        ],
        'lingkar_pisak' => [
            'image' => 'L. Pisak.png',
            'description' => 'Ukur dari bagian depan ban pinggang melewati selangkangan hingga bagian belakang ban pinggang.',
            'placeholder' => '30',
        ],
        'lingkar_bawah_celana' => [
            'image' => 'Lingkar ujg cln.png',
            'description' => 'Ukur secara melingkar pada bagian ujung bawah kaki celana.',
            'placeholder' => '20',
        ],
        'lingkar_paha' => [
            'image' => 'Panduan Mengukur Lingkar Paha.png',
            'description' => 'Lingkarkan pita ukur pada bagian paha yang paling lebar. Pastikan pita ukur melingkar lurus dan tidak terlalu ketat.',
            'placeholder' => '60',
        ],
        'panjang_bawahan' => [
            'image' => 'Panjang Rok dan Celana.png',
            'description' => 'Ukur dari garis pinggang hingga ujung rok atau celana sesuai panjang yang diinginkan.',
            'placeholder' => '90',
        ],
        'lingkar_ketiak' => [
            'image' => 'Lingkar Ketiak.png',
            'description' => 'Lingkarkan pita ukur mengelilingi pangkal lengan melewati bagian bawah ketiak dan puncak bahu.',
            'placeholder' => '40',
        ],
        'panjang_lengan' => [
            'image' => 'Pjg Lgn.png',
            'description' => 'Ukur dari puncak lengan ke bawah hingga tulang pergelangan tangan yang menonjol.',
            'placeholder' => '50',
        ],
        'lingkar_lengan_atas' => [
            'image' => 'L. atas.png',
            'description' => 'Lingkarkan pita ukur pada bagian lengan atas terbesar secara pas dan tidak menekan kulit.',
            'placeholder' => '30',
        ],
        'lingkar_pergelangan_tangan' => [
            'image' => 'L. prglngn tgn.png',
            'description' => 'Lingkarkan pita ukur pada pergelangan tangan di bagian paling kecil. Jangan terlalu ketat.',
            'placeholder' => '16',
        ],
        'lingkar_leher' => [
            'image' => 'L. lhr.png',
            'description' => 'Lingkarkan pita ukur mengelilingi pangkal leher bagian bawah secara pas. Beri sedikit kelonggaran.',
            'placeholder' => '35',
        ],
        'tinggi_puncak_dada' => [
            'image' => 'ukuran tinggi puncak payudara.jpg',
            'description' => 'Ukur dari titik bahu bagian atas dekat pangkal leher hingga tepat pada bagian puncak dada.',
            'placeholder' => '25',
        ],
        'jarak_puncak_dada' => [
            'image' => 'J.PD.png',
            'description' => 'Ukur secara mendatar dari titik puncak dada sebelah kanan ke titik puncak dada sebelah kiri.',
            'placeholder' => '18',
        ],
    ];
@endphp

<style>
    .measurement-page {
        background: #faf7f3;
        min-height: 100vh;
    }

    .measurement-title {
        font-family: 'Playfair Display', serif;
        color: #39332f;
    }

    .measurement-card {
        border: 1px solid #eee3df;
        transition: .2s;
    }

    .measurement-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,.05);
    }

    .measurement-number {
        width: 34px;
        height: 34px;
        background: #d9a29b;
        color: white;
        font-size: 13px;
    }

    .measurement-input {
        border: 1px solid #ded1c9;
        border-radius: 8px;
        padding: 10px 12px;
    }

    .measurement-input:focus {
        border-color: #b99b90;
        box-shadow: 0 0 0 3px rgba(217,185,179,.2);
    }

    .measurement-image {
        width: 100%;
        max-width: 230px;
        height: 170px;
        object-fit: contain;
    }

    .measurement-description {
        min-height: 65px;
        font-size: 12px;
        line-height: 1.6;
    }

    .btn-save-measurement {
        background: #d9b9b3;
        color: #39332f;
        border: none;
    }

    .btn-save-measurement:hover {
        background: #9b877d;
        color: white;
    }
</style>

<div class="measurement-page py-5">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('customer.ukuran.index') }}"
               class="text-decoration-none"
               style="color:#9b877d;">
                &larr; Kembali ke Ukuran Saya
            </a>
        </div>

        <div class="text-center mb-5">
            <p class="text-uppercase small mb-2">Body Measurement</p>

            <h1 class="measurement-title">
                Edit Measurement Profile
            </h1>

            <p class="text-muted">
                Perbarui data ukuran tubuh yang sudah tersimpan.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card border-0 shadow-sm p-4 p-md-5">

                    <form action="{{ route('customer.ukuran.update', $profile->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <h5 class="mb-4">Informasi Profil</h5>

                        <div class="mb-4">
                            <label class="form-label">Nama Profil</label>

                            <input type="text"
                                   name="profile_name"
                                   class="form-control measurement-input"
                                   value="{{ old('profile_name', $profile->profile_name) }}"
                                   required>

                            @error('profile_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Pemilik Ukuran</label>

                            <select name="owner"
                                    class="form-select measurement-input"
                                    required>

                                <option value="">Pilih pemilik ukuran</option>

                                @foreach(['Diri Sendiri', 'Ibu', 'Ayah', 'Adik', 'Kakak', 'Lainnya'] as $owner)
                                    <option value="{{ $owner }}"
                                        {{ old('owner', $profile->owner) == $owner ? 'selected' : '' }}>
                                        {{ $owner }}
                                    </option>
                                @endforeach

                            </select>

                            @error('owner')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-2">Ukuran Badan</h5>

                        <p class="text-muted mb-4">
                            Perbarui ukuran badan dalam satuan sentimeter (cm).
                            Nilai sebelumnya akan ditampilkan secara otomatis.
                        </p>

                        <div class="row">

                            @foreach($measurementFields as $field => $label)

                                @php
                                    $guide = $measurementGuides[$field];
                                    $value = old($field, $profile->$field);
                                @endphp

                                <div class="col-md-6 mb-4">

                                    <div class="card measurement-card border-0 shadow-sm rounded-4 h-100">

                                        <div class="card-body p-3">

                                            <div class="d-flex align-items-center gap-2 mb-3">

                                                <span class="measurement-number rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                                </span>

                                                <h5 class="mb-0"
                                                    style="font-family:'Playfair Display',serif;font-size:17px;">
                                                    {{ $label }}
                                                </h5>

                                                <span class="badge rounded-pill ms-auto"
                                                      style="background:#f8e8e4;color:#76574f;">
                                                    cm
                                                </span>

                                            </div>

                                            <hr class="my-3">

                                            <div class="text-center mb-3">
                                                <img
                                                    src="{{ asset('img/ukuran/' . $guide['image']) }}"
                                                    alt="Ilustrasi {{ strtolower($label) }}"
                                                    class="img-fluid rounded-3 measurement-image"
                                                    onerror="this.style.display='none';">
                                            </div>

                                            <p class="text-muted text-center mb-3 measurement-description">
                                                {{ $guide['description'] }}
                                            </p>

                                            <hr class="my-3">

                                            <label class="form-label fw-semibold"
                                                   style="font-size:13px;">
                                                Hasil Pengukuran (cm)
                                            </label>

                                            <input
                                                type="number"
                                                name="{{ $field }}"
                                                class="form-control measurement-input"
                                                step="0.1"
                                                min="0"
                                                max="999.9"
                                                value="{{ $value }}"
                                                placeholder="Contoh: {{ $guide['placeholder'] }}">

                                            @error($field)
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                </div>

                            @endforeach

                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-wrap gap-2 justify-content-end">

                            <a href="{{ route('customer.ukuran.index') }}"
                               class="btn btn-outline-secondary px-4 py-2">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-save-measurement px-4 py-2">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
