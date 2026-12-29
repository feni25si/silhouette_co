
@extends('layouts.app')

@section('content')

<style>
    .booking-page {
        background: #faf7f3;
        min-height: 100vh;
        padding-bottom: 70px;
    }

    .booking-hero {
        background: #eadbd5;
        padding: 55px 20px;
        text-align: center;
    }

    .booking-hero h1,
    .booking-title {
        font-family: 'Playfair Display', serif;
        color: #51413d;
    }

    .booking-card {
        background: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 5px 25px rgba(0,0,0,.05);
    }

    .calendar-day {
        border: none;
        background: #f8f4f1;
        border-radius: 10px;
        padding: 12px 2px;
        color: #51413d;
    }

    .calendar-day:hover:not(:disabled),
    .calendar-day.active {
        background: #a47770;
        color: white;
    }

    .calendar-day:disabled {
        color: #ccc;
        background: #fafafa;
    }

    .session-option {
        border: 1px solid #e6d8d2;
        border-radius: 12px;
        padding: 15px;
        cursor: pointer;
        background: white;
        color: #51413d;
        width: 100%;
        text-align: left;
    }

    .session-option.selected {
        background: #eadbd5;
        border-color: #a47770;
    }

    .session-option:disabled {
        background: #eee;
        color: #999;
        cursor: not-allowed;
        text-decoration: none;
    }

    /* Hanya jam sesi yang dicoret jika jadwal penuh */
    .session-option.full > div {
        text-decoration: line-through;
    }

    .btn-booking {
        background: #a47770;
        color: white;
        border-radius: 25px;
        padding: 12px 25px;
    }

    .btn-booking:hover {
        background: #86605b;
        color: white;
    }
</style>

<div class="booking-page">

    {{-- HERO --}}
    <section class="booking-hero">
        <div class="container">
            <p class="text-uppercase mb-2">Silhouette & Co.</p>
            <h1>Book a Visit</h1>
            <p class="text-muted mb-0">
                Schedule a personal consultation with us.
            </p>
        </div>
    </section>

    <div class="container py-5">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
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

        {{-- FORM BOOKING --}}
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="booking-card p-4 p-md-5">

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf

                        <input type="hidden"
                               name="booking_type"
                               value="custom_order">

                        {{-- PILIH TANGGAL --}}
                        <h3 class="booking-title mb-2">
                            Choose Your Date
                        </h3>

                        <p class="text-muted mb-4">
                            Pilih tanggal kunjungan melalui kalender.
                        </p>

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <button type="button"
                                    class="btn btn-light"
                                    id="prevMonth">
                                &laquo;
                            </button>

                            <h5 id="monthYear"
                                class="booking-title mb-0">
                            </h5>

                            <button type="button"
                                    class="btn btn-light"
                                    id="nextMonth">
                                &raquo;
                            </button>

                        </div>

                        <div class="row row-cols-7 g-2 text-center mb-2">
                            @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)
                                <div class="col">
                                    <small class="fw-bold text-muted">
                                        {{ $day }}
                                    </small>
                                </div>
                            @endforeach
                        </div>

                        <div id="calendarDays"
                             class="row row-cols-7 g-2 text-center">
                        </div>

                        <input type="hidden"
                               name="booking_date"
                               id="bookingDate"
                               required>

                        <hr class="my-4">

                        {{-- PILIH SESI --}}
                        <h3 class="booking-title mb-2">
                            Choose Your Session
                        </h3>

                        <p class="text-muted mb-3">
                            Setiap sesi hanya tersedia untuk satu pelanggan per hari.
                        </p>

                        <input type="hidden"
                               name="session"
                               id="selectedSession"
                               required>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <button type="button"
                                        class="session-option"
                                        data-session="pagi"
                                        disabled>

                                    <strong>☀️ Pagi</strong>
                                    <div>08.00 – 10.00</div>
                                    <small class="session-status">
                                        Pilih tanggal dahulu
                                    </small>

                                </button>
                            </div>

                            <div class="col-md-4">
                                <button type="button"
                                        class="session-option"
                                        data-session="siang"
                                        disabled>

                                    <strong>🌤️ Siang</strong>
                                    <div>11.00 – 14.00</div>
                                    <small class="session-status">
                                        Pilih tanggal dahulu
                                    </small>

                                </button>
                            </div>

                            <div class="col-md-4">
                                <button type="button"
                                        class="session-option"
                                        data-session="sore"
                                        disabled>

                                    <strong>🌅 Sore</strong>
                                    <div>15.00 – 17.00</div>
                                    <small class="session-status">
                                        Pilih tanggal dahulu
                                    </small>

                                </button>
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- INFORMASI PELANGGAN --}}
                        <div class="mb-4">

                            <h3 class="booking-title mb-3">
                                Informasi Pelanggan
                            </h3>

                            <div class="p-3 p-md-4 rounded-3"
                                 style="background: #faf7f3; border: 1px solid #eadbd5;">

                                <div class="mb-3">
                                    <label class="form-label text-muted">
                                        Nama Lengkap
                                    </label>

                                    <p class="fw-semibold mb-0">
                                        {{ auth()->user()->name }}
                                    </p>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted">
                                        Email
                                    </label>

                                    <p class="fw-semibold mb-0">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>

                                <div>
                                    <label class="form-label text-muted">
                                        Nomor Telepon
                                    </label>

                                    <p class="fw-semibold mb-0">
                                        {{ auth()->user()->phone ?? 'Nomor telepon belum diisi' }}
                                    </p>
                                </div>

                                <small class="text-muted d-block mt-3">
                                    Informasi pelanggan diambil otomatis dari akun yang sedang login.
                                </small>

                            </div>
                        </div>

                        {{-- CATATAN --}}
                        <div class="mb-4">

                            <label class="form-label">
                                Catatan Tambahan
                            </label>

                            <textarea name="notes"
                                      class="form-control"
                                      rows="3"
                                      maxlength="1000"
                                      placeholder="Tuliskan kebutuhan konsultasimu...">{{ old('notes') }}</textarea>

                        </div>

                        {{-- TOMBOL KIRIM --}}
                        <button type="submit"
                                class="btn btn-booking w-100"
                                id="submitBooking"
                                disabled>
                            Kirim Booking
                        </button>

                    </form>

                </div>
            </div>
        </div>

        {{-- RIWAYAT BOOKING --}}
        <div class="mt-5">

            <h3 class="booking-title mb-3">
                Riwayat Booking Saya
            </h3>

            <p class="text-muted mb-4">
                Lihat jadwal konsultasi dan status booking kamu.
            </p>

            @forelse ($bookings as $booking)

                <div class="booking-card p-4 mb-3">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                        {{-- INFORMASI BOOKING --}}
                        <div>

                            <h5 class="booking-title mb-2">
                                Konsultasi Custom Tailoring
                            </h5>

                            <p class="mb-1">
                                <i class="bi bi-calendar3 me-2"></i>
                                {{ $booking->booking_date->format('d M Y') }}
                            </p>

                            <p class="mb-1">
                                <i class="bi bi-clock me-2"></i>
                                {{ ucfirst($booking->session) }}
                            </p>

                            <p class="text-muted small mb-0">
                                @if ($booking->session === 'pagi')
                                    08.00 – 10.00
                                @elseif ($booking->session === 'siang')
                                    11.00 – 14.00
                                @else
                                    15.00 – 17.00
                                @endif
                            </p>

                        </div>

                        {{-- STATUS DAN TOMBOL PEMBATALAN --}}
                        <div class="d-flex flex-column align-items-end gap-2">

                            @php
                                $statusLabels = [
                                    'pending' => 'Menunggu Konfirmasi',
                                    'confirmed' => 'Dikonfirmasi',
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ];

                                $statusColors = [
                                    'pending' => 'warning',
                                    'confirmed' => 'success',
                                    'completed' => 'primary',
                                    'cancelled' => 'danger',
                                ];
                            @endphp

                            <span class="badge bg-{{ $statusColors[$booking->status] ?? 'secondary' }}"
                                style="font-size: 13px; padding: 8px 12px;">
                                {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                            </span>

                            @if ($booking->status === 'pending')

                                <form action="{{ route('booking.cancel', $booking->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">

                                    @csrf

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">

                                        <i class="bi bi-x-circle me-1"></i>
                                        Batalkan Booking

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                    {{-- CATATAN BOOKING --}}
                    @if ($booking->notes)

                        <hr>

                        <p class="small mb-0">
                            <strong>Catatan:</strong>
                            {{ $booking->notes }}
                        </p>

                    @endif

                </div>

            @empty

                <div class="booking-card p-4 text-center">

                    <i class="bi bi-calendar-heart fs-1 mb-3 d-block"
                       style="color: #a47770;">
                    </i>

                    <h5 class="booking-title">
                        Belum Ada Riwayat Booking
                    </h5>

                    <p class="text-muted mb-0">
                        Booking konsultasi yang kamu buat akan muncul di sini.
                    </p>

                </div>

            @endforelse

        </div>

    </div>
</div>

{{-- JAVASCRIPT KALENDER DAN KETERSEDIAAN SESI --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarDays = document.getElementById('calendarDays');
    const monthYear = document.getElementById('monthYear');
    const bookingDate = document.getElementById('bookingDate');
    const selectedSession = document.getElementById('selectedSession');
    const submitBooking = document.getElementById('submitBooking');

    const sessionButtons = document.querySelectorAll('.session-option');

    let currentDate = new Date();
    currentDate.setHours(0, 0, 0, 0);

    let displayedMonth = new Date(
        currentDate.getFullYear(),
        currentDate.getMonth(),
        1
    );

    let bookedSessions = [];

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function renderCalendar() {

        calendarDays.innerHTML = '';

        const year = displayedMonth.getFullYear();
        const month = displayedMonth.getMonth();

        monthYear.textContent = displayedMonth.toLocaleDateString(
            'id-ID',
            {
                month: 'long',
                year: 'numeric'
            }
        );

        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);

        let startDay = (firstDay.getDay() + 6) % 7;

        for (let i = 0; i < startDay; i++) {
            calendarDays.innerHTML += '<div class="col"></div>';
        }

        for (let day = 1; day <= lastDay.getDate(); day++) {

            const date = new Date(year, month, day);
            const dateString = formatDate(date);

            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'calendar-day w-100';
            button.textContent = day;

            button.disabled = date < currentDate;

            if (bookingDate.value === dateString) {
                button.classList.add('active');
            }

            button.addEventListener('click', function () {

                bookingDate.value = dateString;
                selectedSession.value = '';
                submitBooking.disabled = true;

                renderCalendar();
                loadAvailability(dateString);

            });

            const col = document.createElement('div');

            col.className = 'col';
            col.appendChild(button);

            calendarDays.appendChild(col);

        }
    }

    async function loadAvailability(date) {

        sessionButtons.forEach(button => {

            button.disabled = true;
            button.classList.remove('selected', 'full');

            button.querySelector('.session-status').textContent = 'Memuat...';

        });

        try {

            const response = await fetch(
                `{{ route('booking.availability') }}?date=${encodeURIComponent(date)}`
            );

            if (!response.ok) {
                throw new Error('Gagal memuat jadwal');
            }

            const data = await response.json();

            bookedSessions = data.booked;

            sessionButtons.forEach(button => {

                const session = button.dataset.session;
                const status = button.querySelector('.session-status');

                if (bookedSessions.includes(session)) {

                    button.disabled = true;
                    button.classList.add('full');

                    status.textContent = 'Sudah penuh';

                } else {

                    button.disabled = false;
                    button.classList.remove('full');

                    status.textContent = 'Tersedia';

                }

            });

        } catch (error) {

            sessionButtons.forEach(button => {

                button.disabled = true;

                button.querySelector('.session-status').textContent =
                    'Gagal memuat';

            });

        }
    }

    sessionButtons.forEach(button => {

        button.addEventListener('click', function () {

            sessionButtons.forEach(item => {
                item.classList.remove('selected');
            });

            button.classList.add('selected');

            selectedSession.value = button.dataset.session;

            submitBooking.disabled = false;

        });

    });

    document.getElementById('prevMonth').addEventListener('click', function () {

        const previous = new Date(
            displayedMonth.getFullYear(),
            displayedMonth.getMonth() - 1,
            1
        );

        if (
            previous.getFullYear() < currentDate.getFullYear() ||
            (
                previous.getFullYear() === currentDate.getFullYear() &&
                previous.getMonth() < currentDate.getMonth()
            )
        ) {
            return;
        }

        displayedMonth = previous;

        renderCalendar();

    });

    document.getElementById('nextMonth').addEventListener('click', function () {

        displayedMonth = new Date(
            displayedMonth.getFullYear(),
            displayedMonth.getMonth() + 1,
            1
        );

        renderCalendar();

    });

    renderCalendar();

});
</script>

@endsection
