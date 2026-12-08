
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f2fa;
            font-family: "Times New Roman", serif;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #e8e0f3;
            position: fixed;
            padding: 25px 18px;
        }

        .sidebar h3 {
            color: #594477;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #514363;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #d5c5eb;
        }

        .content {
            margin-left: 240px;
            padding: 35px;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .table th {
            background: #eee8f7;
            color: #514363;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>Eventify</h3>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.events.index') }}">Kelola Workshop</a>
        <a href="{{ route('admin.events.create') }}">Tambah Workshop</a>
        <a href="{{ route('admin.bookings.index') }}" class="active">Kelola Transaksi</a>

        <hr>

        <a href="{{ url('/') }}">Lihat Website</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 mt-3">
                Logout
            </button>
        </form>
    </div>

    <div class="content">

        <h2 class="mb-2">Kelola Transaksi</h2>
        <p class="text-muted mb-4">
            Daftar seluruh pemesanan tiket workshop di Eventify.
        </p>

        <div class="table-container">

            <h4 class="mb-4">Data Pembelian Tiket</h4>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pembeli</th>
                            <th>Email</th>
                            <th>Workshop</th>
                            <th>Jumlah Tiket</th>
                            <th>Total Harga</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $booking->user->name ?? 'Pengguna tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $booking->user->email ?? '-' }}
                                </td>

                                <td>
                                    {{ $booking->event->name ?? 'Workshop tidak ditemukan' }}
                                </td>

                                <td>{{ $booking->quantity }}</td>

                                <td>
                                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $booking->payment_method ?? '-' }}
                                </td>

                                <td>
                                    @if ($booking->payment_status === 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Belum ada transaksi pemesanan tiket.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</body>
</html>
