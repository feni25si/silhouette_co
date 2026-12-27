
@extends('layouts.app')

@section('title', 'Pembayaran DP | Silhouette & Co.')

@section('content')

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

    .form-control, .form-select {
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
            <h2 class="payment-title">Pembayaran DP</h2>
            <p class="text-muted">
                Silakan lakukan pembayaran uang muka untuk pesananmu.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-lg-5">
                <div class="payment-card">
                    <h5 class="mb-4">Ringkasan Pembayaran</h5>

                    <p class="text-muted mb-1">Nomor Pesanan</p>
                    <strong>{{ $order->order_number }}</strong>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Pesanan</span>
                        <strong>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>DP (50%)</span>
                        <strong style="color: #9b877d;">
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
                        <strong>Jumlah yang Dibayar</strong>
                        <strong style="color: #9b877d; font-size: 20px;">
                            Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="mt-4 p-3 rounded"
                         style="background: #faf7f2;">
                        <small class="text-muted">
                            Pembayaran dilakukan dengan sistem DP 50%.
                            Sisa pembayaran dilunasi sebelum pesanan
                            diserahkan atau dikirim.
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="payment-card">

                    <h5 class="mb-4">Formulir Pembayaran</h5>

                    <form action="{{ route('customer.payments.store', $order->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Pembayaran DP melalui QRIS
                                </label>

                                <input type="hidden" name="payment_method" value="qris">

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
                                        Silakan scan QRIS di atas untuk membayar DP pesanan.
                                    </p>
                                </div>

                                <div class="mt-3 p-3 rounded"
                                    style="background: #faf3f0;">

                                    <div class="text-muted small">
                                        Nominal pembayaran DP
                                    </div>

                                    <div class="fw-bold"
                                        style="font-size: 23px; color: #8d7067;">
                                        Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>


                            @error('payment_method')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-light border">
                            <strong>Informasi Pembayaran</strong>
                            <p class="small text-muted mb-0 mt-2">
                                Informasi rekening bank dan kode QRIS
                                akan diberikan oleh pihak Silhouette & Co.
                                sebelum pembayaran dilakukan.
                            </p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Upload Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="proof_image"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal 2 MB.
                            </small>

                            @error('proof_image')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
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
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-payment w-100">
                            Kirim Bukti Pembayaran
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

