
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengunjung - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: "Times New Roman", serif;
            background: #f7f5fa;
            color: #393342;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #e9e1f2;
            padding: 30px 22px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .brand {
            color: #765b91;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #51445f;
            padding: 13px 16px;
            margin-bottom: 12px;
            border-radius: 10px;
            font-size: 19px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #8669a5;
            color: white;
        }

        .main-content {
            margin-left: 245px;
            padding: 45px;
        }

        .welcome-box, .info-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .info-card {
            height: 100%;
        }

        .info-card h3 {
            color: #80639f;
            font-weight: bold;
        }

        .btn-purple {
            display: inline-block;
            background: #80639f;
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 9px;
            text-decoration: none;
        }

        .btn-purple:hover {
            background: #684d87;
            color: white;
        }

        .btn-outline-purple {
            color: #80639f;
            border: 1px solid #80639f;
            padding: 9px 20px;
            border-radius: 9px;
        }

        .table th {
            background: #eee8f5;
            color: #51445f;
        }

        .table td, .table th {
            padding: 13px;
            vertical-align: middle;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .status-paid {
            background: #d9f2e3;
            color: #247447;
        }

        .status-pending {
            background: #fff0cf;
            color: #926400;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR PENGUNJUNG -->
    <div class="sidebar">
        <div class="brand">Eventify.</div>

        <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
        <a href="{{ url('/') }}">Cari Workshop</a>
        <a href="{{ route('bookings.history') }}">Riwayat Transaksi</a>
        <a href="{{ route('profile.edit') }}">Profil Saya</a>
        <a href="{{ url('/') }}">Lihat Website</a>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h1>Dashboard Pengunjung</h1>
                <p class="text-secondary mb-0">
                    Selamat datang di Eventify. Temukan workshop favoritmu!
                </p>
            </div>

            <div class="text-end">
                <strong>{{ Auth::user()->name }}</strong>

                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-purple">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- SAMBUTAN -->
        <div class="welcome-box">
            <h2>Halo, {{ Auth::user()->name }}! 👋</h2>

            <p class="text-secondary">
                Senang melihat kamu kembali di Eventify.
                Yuk, temukan workshop menarik dan pesan tiket favoritmu!
            </p>

            <a href="{{ url('/') }}" class="btn-purple">
                Jelajahi Workshop
            </a>
        </div>

        <!-- INFORMASI PENGUNJUNG -->
        <div class="row g-4 mb-4">

            <div class="col-md-6">
                <div class="info-card">
                    <p class="text-secondary">Akun Saya</p>
                    <h3>{{ Auth::user()->name }}</h3>
                    <p class="mb-0">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-card">
                    <p class="text-secondary">Total Pemesanan</p>
                    <h3>{{ \App\Models\Booking::where('user_id', Auth::id())->count() }}</h3>
                    <p class="mb-0">Transaksi tiket kamu di Eventify</p>
                </div>
            </div>

        </div>

        <!-- PEMESANAN TERBARU -->
        <div class="welcome-box">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h3 class="mb-0">Pemesanan Terbaru</h3>

                <a href="{{ route('bookings.history') }}" class="btn-purple">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Workshop</th>
                            <th>Jumlah Tiket</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $booking->event->name ?? 'Workshop tidak tersedia' }}</td>
                                <td>{{ $booking->quantity }}</td>
                                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td>
                                    @if ($booking->payment_status === 'paid')
                                        <span class="status status-paid">Lunas</span>
                                    @else
                                        <span class="status status-pending">Belum Dibayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary">
                                    Kamu belum memiliki transaksi pemesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MENU PENGUNJUNG -->
        <div class="welcome-box">
            <h3>Menu Pengunjung</h3>

            <p class="text-secondary">
                Nikmati berbagai fitur yang tersedia untuk kamu.
            </p>

            <div class="d-flex flex-wrap gap-3">
                <a href="{{ url('/') }}" class="btn-purple">Cari Workshop</a>
                <a href="{{ route('bookings.history') }}" class="btn-purple">Riwayat Transaksi</a>
                <a href="{{ route('profile.edit') }}" class="btn-purple">Edit Profil</a>
            </div>
        </div>

    </div>

</body>
</html>
