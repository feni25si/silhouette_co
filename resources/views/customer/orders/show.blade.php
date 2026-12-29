
@extends('layouts.app')

@section('title', 'Detail Pesanan | Silhouette & Co.')

@section('content')

<style>
    .order-detail-page {
        background: #faf7f3;
        min-height: 100vh;
        padding: 55px 0 80px;
    }

    .detail-title {
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        color: #39332f;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #eee5df;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .detail-card h5 {
        font-family: 'Playfair Display', serif;
        color: #39332f;
        margin-bottom: 20px;
    }

    .detail-label {
        color: #95877f;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #514740;
        font-size: 14px;
        font-weight: 600;
    }

    .product-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 16px 0;
        border-bottom: 1px solid #eee8e3;
    }

    .product-name {
        font-size: 14px;
        font-weight: 600;
        color: #39332f;
    }

    .product-info {
        font-size: 12px;
        color: #95877f;
        margin-top: 5px;
    }

    .product-price {
        font-size: 14px;
        font-weight: 600;
        color: #514740;
        white-space: nowrap;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin: 13px 0;
        color: #71645d;
        font-size: 14px;
    }

    .summary-total {
        border-top: 1px solid #eee5df;
        padding-top: 17px;
        font-weight: 700;
        color: #39332f;
        font-size: 17px;
    }

    .dp-box {
        background: #faf3f0;
        border: 1px solid #ead9d3;
        border-radius: 10px;
        padding: 17px;
        margin-top: 20px;
    }

    .dp-amount {
        color: #8d7067;
        font-size: 21px;
        font-weight: 700;
    }

    .status-badge {
        display: inline-block;
        background: #f5eee9;
        color: #8d756a;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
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

<section class="order-detail-page">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('customer.orders.index') }}" class="back-link">
                &larr; Kembali ke Pesanan Saya
            </a>

            <h1 class="detail-title mt-3">Detail Pesanan</h1>

            <p class="text-muted mb-0">
                Informasi lengkap pesanan pre-order kamu.
            </p>
        </div>

        {{-- INFORMASI PESANAN --}}
        <div class="detail-card">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                <div>
                    <div class="detail-label">Nomor Pesanan</div>
                    <div class="detail-value">
                        {{ $order->order_number }}
                    </div>

                    <div class="detail-label mt-3">Tanggal Pesanan</div>
                    <div class="detail-value">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <div>
                    <div class="detail-label mb-2">Status Pesanan</div>
                    <span class="status-badge">
                        {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                    </span>

                    <div class="detail-label mt-3 mb-2">Status Pembayaran</div>
                    <span class="status-badge">
                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                    </span>
                </div>

            </div>
        </div>

        <div class="row">

            {{-- DETAIL PRODUK --}}
            <div class="col-lg-7">

                <div class="detail-card">
                    <h5>Produk yang Dipesan</h5>

                    @foreach ($order->items as $item)

                        <div class="product-row">
                            <div>
                                <div class="product-name">
                                    {{ $item->product_name }}
                                </div>

                                <div class="product-info">
                                    Jumlah: {{ $item->quantity }}
                                </div>

                                @if ($item->color_name)
                                    <div class="product-info">
                                        Warna: {{ $item->color_name }}
                                    </div>
                                @endif

                                @if ($item->size_label)
                                    <div class="product-info">
                                        Ukuran: {{ $item->size_label }}
                                    </div>
                                @elseif ($item->custom_measurements)
                                    <div class="product-info">
                                        Ukuran: Custom Measurement
                                    </div>

                                    @foreach ($item->custom_measurements as $key => $value)
                                        <div class="product-info">
                                            {{ ucwords(str_replace('_', ' ', $key)) }}:
                                            {{ $value }} cm
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="product-price">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>

                    @endforeach
                </div>

                {{-- INFORMASI PENERIMA --}}
                <div class="detail-card">
                    <h5>Informasi Penerima</h5>

                    <div class="mb-3">
                        <div class="detail-label">Nama Penerima</div>
                        <div class="detail-value">
                            {{ $order->recipient_name }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="detail-label">Nomor HP</div>
                        <div class="detail-value">
                            {{ $order->phone }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="detail-label">Metode Pengambilan</div>
                        <div class="detail-value">
                            {{ $order->shipping_method === 'courier' ? 'Pengiriman Kurir' : 'Ambil di Toko' }}
                        </div>
                    </div>

                    @if ($order->shipping_method === 'courier')
                        <div class="mb-3">
                            <div class="detail-label">Alamat Pengiriman</div>
                            <div class="detail-value">
                                {{ $order->shipping_address }}
                            </div>
                        </div>

                        @if ($order->courier_name)
                            <div class="mb-3">
                                <div class="detail-label">Kurir</div>
                                <div class="detail-value">
                                    {{ $order->courier_name }}
                                </div>
                            </div>
                        @endif

                        @if ($order->tracking_number)
                            <div>
                                <div class="detail-label">Nomor Resi</div>
                                <div class="detail-value">
                                    {{ $order->tracking_number }}
                                </div>
                            </div>
                        @endif
                    @endif

                    @if ($order->notes)
                        <div class="mt-3">
                            <div class="detail-label">Catatan Pesanan</div>
                            <div class="detail-value">
                                {{ $order->notes }}
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            {{-- RINGKASAN PEMBAYARAN --}}
            <div class="col-lg-5">

                <div class="detail-card">
                    <h5>Ringkasan Pembayaran</h5>

                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <span>
                            Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span>
                            Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="summary-row summary-total">
                        <span>Total Pesanan</span>
                        <span>
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="dp-box">
                        <div class="detail-label">
                            DP 50% (Pembayaran Awal)
                        </div>

                        <div class="dp-amount">
                            Rp{{ number_format($order->dp_amount, 0, ',', '.') }}
                        </div>

                        <hr style="border-color: #e8d8d1;">

                        <div class="summary-row mb-0">
                            <span>Sisa Pembayaran</span>
                            <strong>
                                Rp{{ number_format($order->remaining_amount, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                    
                @php
                    $dpPayment = $order->payments
                        ->where('payment_type', 'dp')
                        ->sortByDesc('id')
                        ->first();

                    $remainingPayment = $order->payments
                        ->where('payment_type', 'remaining')
                        ->sortByDesc('id')
                        ->first();
                @endphp

                {{-- STATUS PEMBAYARAN DP --}}
                @if (!$dpPayment || $dpPayment->status === 'rejected')

                    <div class="mt-4 p-3 rounded" style="background: #faf7f2;">

                        @if ($dpPayment && $dpPayment->status === 'rejected')
                            <p class="text-danger small mb-2">
                                Pembayaran DP sebelumnya ditolak.
                                Silakan kirim ulang bukti pembayaran.
                            </p>
                        @else
                            <p class="small mb-2">
                                Silakan lakukan pembayaran DP sebesar 50%.
                            </p>
                        @endif

                        <a href="{{ route('customer.payments.create', ['orderId' => $order->id, 'type' => 'dp']) }}"
                        class="btn w-100"
                        style="background: #9b877d; color: white; padding: 12px; border-radius: 9px;">
                            Bayar DP Sekarang
                        </a>
                    </div>

                @elseif ($dpPayment->status === 'pending')

                    <div class="alert alert-warning mt-4 mb-0">
                        Bukti pembayaran DP sudah dikirim dan sedang menunggu verifikasi Admin.
                    </div>

                @elseif ($dpPayment->status === 'verified')

                    <div class="alert alert-success mt-4">
                        Pembayaran DP berhasil diverifikasi.
                    </div>

                    {{-- STATUS PELUNASAN --}}
                    @if ((float) $order->remaining_amount <= 0)

                        <div class="alert alert-success mb-0">
                            Pesanan sudah lunas. Terima kasih telah berbelanja di Silhouette & Co.
                        </div>

                    @elseif (!$remainingPayment || $remainingPayment->status === 'rejected')

                        <div class="mt-3 p-3 rounded" style="background: #faf7f2;">

                            @if ($remainingPayment && $remainingPayment->status === 'rejected')
                                <p class="text-danger small mb-2">
                                    Pembayaran pelunasan sebelumnya ditolak.
                                    Silakan lakukan pembayaran kembali.
                                </p>
                            @else
                                <p class="small mb-2">
                                    Silakan selesaikan sisa pembayaran pesananmu.
                                </p>
                            @endif

                            <div class="fw-bold mb-3" style="color: #8d7067; font-size: 20px;">
                                Rp{{ number_format($order->remaining_amount, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('customer.payments.create', ['orderId' => $order->id, 'type' => 'remaining']) }}"
                            class="btn w-100"
                            style="background: #9b877d; color: white; padding: 12px; border-radius: 9px;">
                                Bayar Pelunasan
                            </a>

                        </div>

                    @elseif ($remainingPayment->status === 'pending')

                        @if ($remainingPayment->payment_method === 'cash')

                            <div class="alert alert-warning mt-3 mb-0">
                                Pilihan pembayaran tunai sudah dicatat.
                                Silakan bayar saat mengambil pesanan di toko.
                                Pembayaran akan dikonfirmasi oleh Admin setelah uang diterima.
                            </div>

                        @else

                            <div class="alert alert-warning mt-3 mb-0">
                                Bukti pembayaran pelunasan sudah dikirim dan sedang menunggu verifikasi Admin.
                            </div>

                        @endif

                    @elseif ($remainingPayment->status === 'verified')

                        <div class="alert alert-success mt-3 mb-0">
                            <strong>Pelunasan berhasil diverifikasi!</strong>
                            <br>
                            Pesananmu sudah lunas.
                        </div>

                    @endif

                @endif
                </div>

            </div>

        </div>

    </div>
</section>

@endsection
