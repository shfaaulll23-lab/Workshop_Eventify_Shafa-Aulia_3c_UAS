
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: "Times New Roman", serif;
            background: #f7f5fb;
            color: #393344;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #e9e2f3;
            position: fixed;
            padding: 28px 20px;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
            color: #6b4b8a;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 10px;
            color: #51445f;
            text-decoration: none;
            border-radius: 9px;
            font-size: 17px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #8063a3;
            color: white;
        }

        .main-content {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            height: 100%;
        }

        .stat-card h2 {
            color: #765994;
            font-weight: bold;
            margin-top: 12px;
        }

        .stat-label {
            color: #777080;
            font-size: 17px;
        }

        .section-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-top: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .btn-lavender {
            background: #8063a3;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-lavender:hover {
            background: #684c89;
            color: white;
        }

        .logout-btn {
            background: transparent;
            border: 1px solid #8063a3;
            color: #684c89;
            border-radius: 8px;
            padding: 7px 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    @php
        $totalWorkshop = \App\Models\Event::count();

        $totalPengunjung = \App\Models\User::where('role', 'pengunjung')->count();

        $totalTransaksi = \App\Models\Booking::count();

        $transaksiLunas = \App\Models\Booking::where('payment_status', 'paid')->count();

        $transaksiBelumDibayar = \App\Models\Booking::where('payment_status', 'pending')->count();

        $totalTiketTerjual = \App\Models\Booking::where('payment_status', 'paid')->sum('quantity');
    @endphp

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">Eventify.</div>

        <a href="{{ route('admin.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('admin.events.index') }}">
            Kelola Workshop
        </a>

        <a href="{{ route('admin.events.create') }}">
            Tambah Workshop
        </a>

        <a href="{{ route('admin.bookings.index') }}">
            Data Transaksi
        </a>

        <a href="{{ route('admin.users.index') }}">
            Data Pengguna
        </a>

        <a href="{{ url('/') }}">
            Lihat Website
        </a>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <div class="topbar">
            <div>
                <h2>Dashboard Admin</h2>
                <p class="text-muted mb-0">
                    Selamat datang di halaman pengelolaan Eventify.
                </p>
            </div>

            <div class="text-end">
                <strong>{{ auth()->user()->name }}</strong>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn mt-2">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="row g-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Workshop</div>
                    <h2>{{ $totalWorkshop }}</h2>
                    <p class="text-muted mb-0">Workshop terdaftar</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Pengunjung</div>
                    <h2>{{ $totalPengunjung }}</h2>
                    <p class="text-muted mb-0">Akun pengunjung terdaftar</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Transaksi</div>
                    <h2>{{ $totalTransaksi }}</h2>
                    <p class="text-muted mb-0">Seluruh pemesanan tiket</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Tiket Terjual</div>
                    <h2>{{ $totalTiketTerjual }}</h2>
                    <p class="text-muted mb-0">Tiket dari transaksi lunas</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Transaksi Lunas</div>
                    <h2>{{ $transaksiLunas }}</h2>
                    <p class="text-muted mb-0">Pembayaran berhasil</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Belum Dibayar</div>
                    <h2>{{ $transaksiBelumDibayar }}</h2>
                    <p class="text-muted mb-0">Menunggu pembayaran</p>
                </div>
            </div>

        </div>

        <!-- PENGELOLAAN WORKSHOP -->
        <div class="section-card">
            <h4>Pengelolaan Workshop</h4>

            <p class="text-muted">
                Kelola informasi workshop yang tersedia di Eventify.
            </p>

            <a href="{{ route('admin.events.index') }}" class="btn-lavender">
                Kelola Workshop
            </a>

            <a href="{{ route('admin.events.create') }}" class="btn-lavender ms-2">
                + Tambah Workshop
            </a>
        </div>

        <!-- TRANSAKSI -->
        <div class="section-card">
            <h4>Pengelolaan Transaksi</h4>

            <p class="text-muted">
                Lihat seluruh data pemesanan dan pembayaran tiket pengunjung.
            </p>

            <a href="{{ route('admin.bookings.index') }}" class="btn-lavender">
                Lihat Data Transaksi
            </a>
        </div>

        <!-- PENGGUNA -->
        <div class="section-card">
            <h4>Pengelolaan Pengguna</h4>

            <p class="text-muted">
                Lihat daftar akun pengunjung yang sudah terdaftar di Eventify.
            </p>

            <a href="{{ route('admin.users.index') }}" class="btn-lavender">
                Lihat Data Pengguna
            </a>
        </div>

        <!-- INFORMASI ADMIN -->
        <div class="section-card">
            <h4>Informasi Admin</h4>
            <p class="mb-1">Nama: {{ auth()->user()->name }}</p>
            <p class="mb-0">Role: Administrator</p>
        </div>

    </div>

</body>
</html>
