
@extends('layouts.app')

@section('title', 'Checkout | Silhouette & Co.')

@section('content')

<style>
    .checkout-page {
        background: #faf7f3;
        min-height: 100vh;
        padding: 55px 0 80px;
    }

    .checkout-title {
        font-family: 'Playfair Display', serif;
        color: #39332f;
        font-size: 34px;
    }

    .checkout-card {
        background: #fff;
        border: 1px solid #eee5df;
        border-radius: 15px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .checkout-card h5 {
        font-family: 'Playfair Display', serif;
        color: #39332f;
        margin-bottom: 22px;
    }

    .checkout-label {
        color: #514740;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .checkout-input {
        border: 1px solid #e5d9d2;
        border-radius: 9px;
        padding: 12px 14px;
        width: 100%;
        font-size: 14px;
    }

    .checkout-input:focus {
        outline: none;
        border-color: #b99a91;
        box-shadow: 0 0 0 3px rgba(217, 185, 179, .2);
    }

    .shipping-option {
        border: 1px solid #e5d9d2;
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        display: block;
        margin-bottom: 12px;
    }

    .shipping-option:has(input:checked) {
        border-color: #b99a91;
        background: #faf4f1;
    }

    .shipping-option input {
        accent-color: #9b877d;
    }

    .product-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #eee8e3;
    }

    .product-name {
        color: #39332f;
        font-weight: 600;
        font-size: 14px;
    }

    .product-detail {
        color: #95877f;
        font-size: 12px;
        margin-top: 5px;
    }

    .product-price {
        color: #514740;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin: 14px 0;
        font-size: 14px;
        color: #71645d;
    }

    .summary-total {
        border-top: 1px solid #e9dfd9;
        padding-top: 17px;
        font-weight: 700;
        color: #39332f;
        font-size: 17px;
    }

    .dp-box {
        background: #faf3f0;
        border: 1px solid #ead9d3;
        border-radius: 11px;
        padding: 17px;
        margin-top: 20px;
    }

    .dp-box strong {
        color: #8d7067;
        font-size: 21px;
    }

    .btn-checkout {
        background: #9b877d;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 14px;
        width: 100%;
        font-weight: 600;
        transition: .2s;
    }

    .btn-checkout:hover {
        background: #806d64;
        color: white;
    }

    .back-link {
        color: #9b877d;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link:hover {
        color: #39332f;
    }
</style>

<section class="checkout-page">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('cart.index') }}" class="back-link">
                &larr; Kembali ke Keranjang
            </a>

            <h1 class="checkout-title mt-3">Checkout</h1>
            <p class="text-muted">
                Lengkapi informasi pesanan sebelum melakukan pembayaran.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- FORM DATA PENERIMA --}}
                <div class="col-lg-7">

                    <div class="checkout-card">
                        <h5>Informasi Penerima</h5>

                        <div class="mb-3">
                            <label class="checkout-label">
                                Nama Penerima
                            </label>

                            <input
                                type="text"
                                name="recipient_name"
                                class="checkout-input"
                                value="{{ old('recipient_name', auth()->user()->name) }}"
                                placeholder="Masukkan nama penerima"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="checkout-label">
                                Nomor HP / WhatsApp
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="checkout-input"
                                value="{{ old('phone') }}"
                                placeholder="Contoh: 081234567890"
                                required
                            >
                        </div>
                    </div>

                    {{-- METODE PENGIRIMAN --}}
                    <div class="checkout-card">
                        <h5>Metode Pengambilan Pesanan</h5>

                        <label class="shipping-option">
                            <div class="d-flex align-items-start gap-3">
                                <input
                                    type="radio"
                                    name="shipping_method"
                                    value="courier"
                                    class="mt-1"
                                    {{ old('shipping_method', 'courier') == 'courier' ? 'checked' : '' }}
                                >

                                <div>
                                    <strong>Pengiriman Kurir</strong>
                                    <div class="product-detail">
                                        Pesanan dikirim ke alamat penerima.
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="shipping-option">
                            <div class="d-flex align-items-start gap-3">
                                <input
                                    type="radio"
                                    name="shipping_method"
                                    value="pickup"
                                    class="mt-1"
                                    {{ old('shipping_method') == 'pickup' ? 'checked' : '' }}
                                >

                                <div>
                                    <strong>Ambil di Toko</strong>
                                    <div class="product-detail">
                                        Pelanggan mengambil pesanan langsung di toko.
                                    </div>
                                </div>
                            </div>
                        </label>

                        <div id="addressSection" class="mt-4">
                            <label class="checkout-label">
                                Alamat Pengiriman
                            </label>

                            <textarea
                                name="shipping_address"
                                id="shippingAddress"
                                class="checkout-input"
                                rows="4"
                                placeholder="Masukkan alamat lengkap, kecamatan, kota, dan kode pos"
                            >{{ old('shipping_address') }}</textarea>
                        </div>

                        <div class="mt-3">
                            <label class="checkout-label">
                                Catatan Pesanan (Opsional)
                            </label>

                            <textarea
                                name="notes"
                                class="checkout-input"
                                rows="3"
                                placeholder="Tambahkan catatan jika diperlukan..."
                            >{{ old('notes') }}</textarea>
                        </div>
                    </div>

                </div>

                {{-- RINGKASAN PESANAN --}}
                <div class="col-lg-5">

                    <div class="checkout-card">
                        <h5>Ringkasan Pesanan</h5>

                        @foreach ($cart->items as $item)
                            <div class="product-item">
                                <div>
                                    <div class="product-name">
                                        {{ $item->catalog->name }}
                                    </div>

                                    <div class="product-detail">
                                        Jumlah: {{ $item->quantity }}
                                    </div>

                                    @if ($item->color)
                                        <div class="product-detail">
                                            Warna: {{ $item->color->color_name }}
                                        </div>
                                    @endif

                                    @if ($item->sizeChart)
                                        <div class="product-detail">
                                            Ukuran: {{ $item->sizeChart->size_label }}
                                        </div>
                                    @elseif ($item->custom_measurements)
                                        <div class="product-detail">
                                            Ukuran: Custom Measurement
                                        </div>
                                    @endif
                                </div>

                                <div class="product-price">
                                    Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach

                        <div class="summary-row mt-4">
                            <span>Subtotal Produk</span>
                            <span>
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <span>Rp0</span>
                        </div>

                        <div class="summary-row summary-total">
                            <span>Total Pesanan</span>
                            <span>
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="dp-box">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold">
                                    DP 50% (Pembayaran Awal)
                                </span>
                                <strong>
                                    Rp{{ number_format(round($subtotal * 0.5), 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between small text-muted">
                                <span>Sisa Pembayaran 50%</span>
                                <span>
                                    Rp{{ number_format($subtotal - round($subtotal * 0.5), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <p class="small text-muted mt-3 mb-4">
                            Semua produk menggunakan sistem pre-order (PO).
                            Produksi akan diproses setelah pembayaran DP dikonfirmasi.
                        </p>

                        <button type="submit" class="btn-checkout">
                            Buat Pesanan
                        </button>

                    </div>

                </div>

            </div>
        </form>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const shippingOptions = document.querySelectorAll(
            'input[name="shipping_method"]'
        );

        const addressSection = document.getElementById('addressSection');
        const shippingAddress = document.getElementById('shippingAddress');

        function toggleAddress() {
            const selected = document.querySelector(
                'input[name="shipping_method"]:checked'
            );

            const isCourier = selected && selected.value === 'courier';

            addressSection.style.display = isCourier ? 'block' : 'none';
            shippingAddress.required = isCourier;
        }

        shippingOptions.forEach(function (option) {
            option.addEventListener('change', toggleAddress);
        });

        toggleAddress();
    });
</script>

@endsection
