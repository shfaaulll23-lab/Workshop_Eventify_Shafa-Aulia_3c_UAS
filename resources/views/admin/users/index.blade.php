
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - Eventify</title>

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

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .table thead th {
            background: #eee8f5;
            color: #51445f;
        }

        .badge-user {
            background: #e9e2f3;
            color: #684c89;
            padding: 7px 12px;
            border-radius: 20px;
        }

        .btn-lavender {
            background: #8063a3;
            color: white;
            padding: 9px 17px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-lavender:hover {
            background: #684c89;
            color: white;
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

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">Eventify.</div>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>

        <a href="{{ route('admin.events.index') }}">Kelola Workshop</a>

        <a href="{{ route('admin.events.create') }}">Tambah Workshop</a>

        <a href="{{ route('admin.bookings.index') }}">Data Transaksi</a>

        <a href="{{ route('admin.users.index') }}" class="active">
            Data Pengguna
        </a>

        <a href="{{ url('/') }}">Lihat Website</a>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Data Pengguna</h2>
                <p class="text-muted">
                    Daftar akun pengunjung yang terdaftar di Eventify.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn-lavender">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Daftar Pengunjung</h4>

                <span class="badge-user">
                    Total: {{ $users->count() }} Pengunjung
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengunjung</th>
                            <th>Email</th>
                            <th>Tanggal Terdaftar</th>
                            <th>Status Akun</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    {{ $user->created_at->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        Pengunjung
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada pengunjung yang terdaftar.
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
