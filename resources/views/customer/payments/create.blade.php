
@extends('layouts.app')

@section('title', ($type === 'dp' ? 'Pembayaran DP' : 'Pelunasan') . ' | Silhouette & Co.')

@section('content')

@php
    $isDp = $type === 'dp';
    $amount = $isDp ? $order->dp_amount : $order->remaining_amount;
@endphp

<style>
    .payment-page {
        background: #faf7f2;
        min-height: 80vh;
        padding: 55px 0 80px;
    }

    .payment-card {
        background: white;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(57, 51, 47, .06);
    }

    .payment-title {
        font-family: 'Playfair Display', serif;
        color: #39332f;
    }

    .payment-option {
        border: 1px solid #e5dcd6;
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        transition: .2s;
    }

    .payment-option:has(input:checked) {
        border-color: #9b877d;
        background: #faf7f2;
    }

    .form-control {
        border-radius: 9px;
        padding: 11px 13px;
    }

    .btn-payment {
        background: #9b877d;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 13px;
    }

    .btn-payment:hover {
        background: #817066;
        color: white;
    }
</style>

<section class="payment-page">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('customer.orders.show', $order->id) }}"
               class="text-decoration-none"
               style="color: #9b877d;">
                &larr; Kembali ke Detail Pesanan
            </a>
        </div>

        <div class="text-center mb-5">
            <h2 class="payment-title">
                {{ $isDp ? 'Pembayaran DP' : 'Pelunasan Pesanan' }}
            </h2>

            <p class="text-muted">
                {{ $isDp
                    ? 'Silakan lakukan pembayaran uang muka pesananmu.'
                    : 'Silakan selesaikan sisa pembayaran pesananmu.' }}
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- Ringkasan --}}
            <div class="col-lg-5">
                <div class="payment-card">

                    <h5 class="mb-4">Ringkasan Pembayaran</h5>

                    <p class="text-muted mb-1">Nomor Pesanan</p>
                    <strong>{{ $order->order_number }}</strong>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Pesanan</span>
                        <strong>
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>DP (50%)</span>
                        <strong>
                            Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Sisa Pembayaran</span>
                        <strong>
                            Rp{{ number_format($order->remaining_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>
                            {{ $isDp ? 'Jumlah DP' : 'Jumlah Pelunasan' }}
                        </strong>

                        <strong style="color: #9b877d; font-size: 20px;">
                            Rp{{ number_format($amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="mt-4 p-3 rounded"
                         style="background: #faf7f2;">
                        <small class="text-muted">
                            {{ $isDp
                                ? 'DP sebesar 50% dibayarkan melalui QRIS. Sisa pembayaran dilunasi setelah DP diverifikasi.'
                                : 'Pelunasan harus diselesaikan sebelum pesanan diserahkan atau dikirim. Pembayaran tunai hanya tersedia untuk pengambilan di toko.' }}
                        </small>
                    </div>

                </div>
            </div>

            {{-- Formulir --}}
            <div class="col-lg-7">
                <div class="payment-card">

                    <h5 class="mb-4">Formulir Pembayaran</h5>

                    <form action="{{ route('customer.payments.store', $order->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                               name="payment_type"
                               value="{{ $type }}">

                        @if($isDp)

                            <input type="hidden"
                                   name="payment_method"
                                   value="qris">

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Pembayaran DP melalui QRIS
                                </label>

                                <div class="text-center p-3 rounded"
                                     style="background: #faf7f2; border: 1px solid #eee5df;">

                                    <img src="{{ asset('img/qris-silhouette.jpg') }}"
                                         alt="QRIS Silhouette & Co."
                                         class="img-fluid"
                                         style="max-width: 350px; border-radius: 8px;">

                                    <p class="fw-semibold mt-3 mb-1">
                                        Silhouette & Co.
                                    </p>

                                    <p class="text-muted small mb-0">
                                        Scan QRIS di atas untuk membayar DP.
                                    </p>
                                </div>
                            </div>

                        @else

                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-3">
                                    Pilih Metode Pelunasan
                                </label>

                                <div class="d-flex flex-column gap-3">

                                    <label class="payment-option">
                                        <input type="radio"
                                               name="payment_method"
                                               value="qris"
                                               class="form-check-input me-2"
                                               {{ old('payment_method', 'qris') === 'qris' ? 'checked' : '' }}>

                                        <strong>QRIS</strong>
                                        <div class="small text-muted ms-4">
                                            Bayar melalui QRIS dan unggah bukti pembayaran.
                                        </div>
                                    </label>

                                    @if($order->shipping_method === 'pickup')
                                        <label class="payment-option">
                                            <input type="radio"
                                                   name="payment_method"
                                                   value="cash"
                                                   class="form-check-input me-2"
                                                   {{ old('payment_method') === 'cash' ? 'checked' : '' }}>

                                            <strong>Tunai di Toko</strong>
                                            <div class="small text-muted ms-4">
                                                Bayar langsung saat mengambil pesanan.
                                            </div>
                                        </label>
                                    @endif

                                </div>

                                @error('payment_method')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        @endif

                        {{-- QRIS --}}
                        <div id="qrisSection"
                             class="{{ !$isDp && old('payment_method', 'qris') !== 'qris' ? 'd-none' : '' }}">

                            @if(!$isDp)
                                <div class="text-center p-3 rounded mb-3"
                                     style="background: #faf7f2; border: 1px solid #eee5df;">

                                    <img src="{{ asset('img/qris-silhouette.jpg') }}"
                                         alt="QRIS Silhouette & Co."
                                         class="img-fluid"
                                         style="max-width: 350px; border-radius: 8px;">

                                    <p class="fw-semibold mt-3 mb-1">
                                        Silhouette & Co.
                                    </p>

                                    <p class="text-muted small mb-0">
                                        Scan QRIS untuk melunasi pesanan.
                                    </p>
                                </div>
                            @endif

                            <div class="p-3 rounded mb-3"
                                 style="background: #faf3f0;">

                                <div class="text-muted small">
                                    Nominal yang harus dibayar
                                </div>

                                <div class="fw-bold"
                                     style="font-size: 23px; color: #8d7067;">
                                    Rp{{ number_format($amount, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Upload Bukti Pembayaran
                                </label>

                                <input type="file"
                                       name="proof_image"
                                       id="proofImage"
                                       class="form-control"
                                       accept="image/jpeg,image/png,image/webp"
                                       {{ $isDp || old('payment_method', 'qris') === 'qris' ? 'required' : '' }}>

                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>

                                @error('proof_image')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                        {{-- Tunai --}}
                        <div id="cashSection"
                             class="{{ $isDp || old('payment_method') !== 'cash' ? 'd-none' : '' }}">

                            <div class="alert alert-light border">
                                <strong>Pembayaran Tunai di Toko</strong>
                                <p class="small text-muted mb-0 mt-2">
                                    Kamu tidak perlu melakukan transfer atau mengunggah bukti pembayaran.
                                    Silakan lakukan pembayaran tunai ketika mengambil pesanan di toko.
                                    Pembayaran akan dicatat dan diverifikasi oleh Admin.
                                </p>
                            </div>

                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Catatan (Opsional)
                            </label>

                            <textarea name="notes"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-payment w-100">
                            {{ $isDp ? 'Kirim Bukti Pembayaran DP' : 'Konfirmasi Pelunasan' }}
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@if(!$isDp)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const methods = document.querySelectorAll('input[name="payment_method"]');
        const qrisSection = document.getElementById('qrisSection');
        const cashSection = document.getElementById('cashSection');
        const proofImage = document.getElementById('proofImage');

        function updatePaymentMethod() {
            const selected = document.querySelector('input[name="payment_method"]:checked');

            if (!selected) return;

            const isQris = selected.value === 'qris';

            qrisSection.classList.toggle('d-none', !isQris);
            cashSection.classList.toggle('d-none', isQris);

            if (proofImage) {
                proofImage.required = isQris;

                if (!isQris) {
                    proofImage.value = '';
                }
            }
        }

        methods.forEach(function (method) {
            method.addEventListener('change', updatePaymentMethod);
        });

        updatePaymentMethod();
    });
</script>
@endif

@endsection
