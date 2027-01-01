
@extends('layouts.app')

@section('title', 'Notifikasi Saya | Silhouette & Co.')

@section('content')

<style>
    .notification-page {
        background: #faf7f2;
        min-height: 80vh;
        padding: 55px 0 80px;
    }

    .notification-header {
        margin-bottom: 30px;
    }

    .notification-header h2 {
        color: #39332f;
        font-family: 'Playfair Display', serif;
        font-weight: 600;
    }

    .notification-card {
        background: white;
        border: 1px solid #eee5df;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 15px;
        transition: .2s;
    }

    .notification-card.unread {
        border-left: 4px solid #d9b9b3;
        background: #fffaf8;
    }

    .notification-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #f3e7e3;
        color: #9b877d;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 19px;
    }

    .notification-title {
        color: #39332f;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .notification-message {
        color: #766c66;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .notification-date {
        color: #a49a94;
        font-size: 12px;
    }

    .notification-action {
        color: #9b877d;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .notification-action:hover {
        color: #39332f;
    }

    .unread-badge {
        background: #d9b9b3;
        color: #39332f;
        border-radius: 20px;
        padding: 5px 11px;
        font-size: 12px;
    }

    .btn-read-all {
        background: #9b877d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
    }

    .btn-read-all:hover {
        background: #79665d;
        color: white;
    }

    .empty-notification {
        background: white;
        border-radius: 15px;
        padding: 65px 20px;
        text-align: center;
        color: #9b877d;
    }

    .empty-notification i {
        font-size: 42px;
        margin-bottom: 15px;
    }
</style>

<div class="notification-page">
    <div class="container">

        {{-- HEADER --}}
        <div class="notification-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2>Notifikasi Saya</h2>
                <p class="text-muted mb-0">
                    Informasi terbaru mengenai pesanan, pembayaran, dan booking kunjunganmu.
                </p>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('customer.notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-read-all">
                        <i class="bi bi-check2-all me-1"></i>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFICATION LIST --}}
        @forelse($notifications as $notification)

            <div class="notification-card {{ $notification->read_at ? '' : 'unread' }}">
                <div class="d-flex gap-3">

                    <div class="notification-icon">
                        <i class="bi bi-bell"></i>
                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <h6 class="notification-title">
                                {{ $notification->data['title'] ?? 'Pemberitahuan' }}
                            </h6>

                            @if(!$notification->read_at)
                                <span class="unread-badge">Belum Dibaca</span>
                            @endif
                        </div>

                        <p class="notification-message">
                            {{ $notification->data['message'] ?? 'Ada informasi terbaru untukmu.' }}
                        </p>

                        @if(!empty($notification->data['order_number']))
                            <p class="notification-date mb-2">
                                Nomor Pesanan:
                                {{ $notification->data['order_number'] }}
                            </p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="notification-date">
                                {{ $notification->created_at->translatedFormat('d F Y, H:i') }}
                            </span>

                            @if(!$notification->read_at)
                                <form action="{{ route('customer.notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-link notification-action p-0">
                                        Lihat Detail
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </form>
                            @elseif(!empty($notification->data['url']))
                                <a href="{{ $notification->data['url'] }}" class="notification-action">
                                    Lihat Detail
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

        @empty

            <div class="empty-notification">
                <i class="bi bi-bell-slash"></i>
                <h5>Belum Ada Notifikasi</h5>
                <p class="mb-0">
                    Informasi pesanan, pembayaran, dan booking akan muncul di sini.
                </p>
            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if($notifications->hasPages())
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
