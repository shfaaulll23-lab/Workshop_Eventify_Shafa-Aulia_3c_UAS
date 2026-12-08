
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventify - Kelola Workshop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #faf9fc;
            font-family: "Times New Roman", serif;
            color: #444052;
        }

        .sidebar {
            width: 230px;
            min-height: 100vh;
            background-color: #eeeaf5;
            position: fixed;
            padding: 25px 18px;
            border-right: 1px solid #e5dfed;
        }

        .sidebar h3 {
            color: #77658f;
            margin-bottom: 35px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #625a6d;
            text-decoration: none;
            padding: 11px 13px;
            border-radius: 6px;
            margin-bottom: 8px;
            font-size: 17px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background-color: #dcd3eb;
            color: #514467;
        }

        .main {
            margin-left: 230px;
            padding: 35px;
        }

        .content-card {
            background-color: #ffffff;
            border: 1px solid #eeeaf2;
            border-radius: 8px;
            padding: 25px;
        }

        .btn-add {
            background-color: #cfc3df;
            color: #493d5c;
            border: none;
            padding: 9px 15px;
        }

        .btn-add:hover {
            background-color: #bdb0d1;
            color: #493d5c;
        }

        .btn-edit {
            background-color: #e9e1f1;
            color: #625477;
            border: none;
        }

        .btn-edit:hover {
            background-color: #dcd3eb;
            color: #514467;
        }

        .btn-delete {
            background-color: #f3dede;
            color: #955c5c;
            border: none;
        }

        .btn-delete:hover {
            background-color: #e9caca;
            color: #704b4b;
        }

        .table thead th {
            background-color: #f3eff7;
            color: #625477;
            font-weight: bold;
            border-bottom: 1px solid #e7e0ed;
        }

        .table td {
            color: #514c59;
            border-color: #f0edf3;
        }

        .text-muted {
            color: #898390 !important;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h3>Eventify.</h3>

        <a href="#" class="active">Dashboard</a>
        <a href="{{ route('admin.events.index') }}">Kelola Workshop</a>
        <a href="#">Transaksi</a>
        <a href="#">Pengguna</a>
    </div>

    <div class="main">
        <h2 class="fw-bold mb-2">Kelola Workshop</h2>
        <p class="text-muted mb-4">Atur dan kelola daftar workshop Eventify.</p>

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Daftar Workshop</h5>

                <a href="{{ route('admin.events.create') }}" class="btn btn-add">
                    + Tambah Workshop
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


<form action="{{ route('admin.events.index') }}" method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-6">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama atau kategori workshop..."
                value="{{ request('search') }}"
            >
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-add">
                Cari
            </button>

            <a href="{{ route('admin.events.index') }}" class="btn btn-light">
                Reset
            </a>
        </div>
    </div>
</form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Workshop</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Kuota</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $event->name }}</td>
                                <td>{{ $event->category }}</td>
                                <td>Rp {{ number_format($event->price, 0, ',', '.') }}</td>
                                <td>{{ $event->quota }}</td>
                                <td>{{ $event->event_date }}</td>

                                <td>
                                    <a href="{{ route('admin.events.edit', $event->id) }}"
                                       class="btn btn-sm btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.events.destroy', $event->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus workshop ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada workshop yang ditambahkan.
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
