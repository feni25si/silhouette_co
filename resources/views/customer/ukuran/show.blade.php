@extends('layouts.app')

@section('title', 'Detail Profil Ukuran | Silhouette & Co.')

@section('content')

<style>
    .measurement-header {
        background: #f5eeeb;
        padding: 45px 0;
    }

    .measurement-header h1 {
        font-family: 'Playfair Display', serif;
        color: #39332f;
    }

    .measurement-detail {
        background: #fff;
        border: 1px solid #eee3df;
        border-radius: 12px;
        padding: 30px;
    }

    .measurement-item {
        padding: 15px;
        background: #faf7f2;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .measurement-item small {
        color: #9b877d;
    }

    .measurement-item h6 {
        color: #39332f;
        margin: 5px 0 0;
    }

    .btn-measurement {
        background: #d9b9b3;
        color: #39332f;
        border: none;
    }

    .btn-measurement:hover {
        background: #9b877d;
        color: white;
    }
</style>

<section class="measurement-header">
    <div class="container">
        <h1>Measurement Details</h1>
        <p class="text-muted mb-0">
            Detail data ukuran tubuh yang tersimpan.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="measurement-detail">

            <div class="mb-4">
                <h3 style="font-family: 'Playfair Display', serif;">
                    {{ $profile->profile_name }}
                </h3>

                <p class="text-muted mb-1">
                    {{ $profile->owner }}
                </p>

                <small class="text-muted">
                    Terakhir diperbarui:
                    {{ $profile->updated_at->format('d M Y') }}
                </small>
            </div>

            <hr>

            <h5 class="mb-3">Data Ukuran Tubuh</h5>

            @php
                $measurementLabels = [
                    'lingkar_dada' => 'Lingkar Dada',
                    'lingkar_pinggang' => 'Lingkar Pinggang',
                    'lingkar_pinggul' => 'Lingkar Pinggul',
                    'tinggi_pinggul' => 'Tinggi Pinggul',
                    'lebar_bahu' => 'Lebar Bahu',
                    'panjang_badan' => 'Panjang Badan',
                    'panjang_muka' => 'Panjang Muka',
                    'panjang_punggung' => 'Panjang Punggung',
                    'panjang_dress' => 'Panjang Dress',
                    'panjang_bawahan' => 'Panjang Bawahan',
                    'lingkar_pisak' => 'Lingkar Pisak',
                    'lingkar_paha' => 'Lingkar Paha',
                    'lingkar_bawah_celana' => 'Lingkar Bawah Celana',
                    'lingkar_ketiak' => 'Lingkar Ketiak',
                    'panjang_lengan' => 'Panjang Lengan',
                    'lingkar_lengan_atas' => 'Lingkar Lengan Atas',
                    'lingkar_pergelangan_tangan' => 'Lingkar Pergelangan Tangan',
                    'tinggi_puncak_dada' => 'Tinggi Puncak Dada',
                    'jarak_puncak_dada' => 'Jarak Puncak Dada',
                    'lingkar_leher' => 'Lingkar Leher',
                ];
            @endphp

            <div class="row">
                @foreach($measurementLabels as $field => $label)
                    @if($profile->$field !== null)
                        <div class="col-md-6">
                            <div class="measurement-item">
                                <small>{{ $label }}</small>
                                <h6>{{ $profile->$field }} cm</h6>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            @if(collect(array_keys($measurementLabels))->every(fn($field) => $profile->$field === null))
                <p class="text-muted">
                    Belum ada data ukuran tubuh yang diisi.
                </p>
            @endif

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('customer.ukuran.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>

                <a href="{{ route('customer.ukuran.edit', $profile->id) }}"
                   class="btn btn-measurement">
                    Edit Profil
                </a>
            </div>

        </div>

    </div>
</section>

@endsection