
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Workshop - Eventify</title>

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
            padding: 28px;
        }

        .form-label {
            font-weight: bold;
            color: #514c59;
        }

        .form-control {
            border: 1px solid #e4deeb;
            border-radius: 6px;
            padding: 10px;
            color: #514c59;
        }

        .form-control:focus {
            border-color: #bdb0d1;
            box-shadow: 0 0 0 0.15rem rgba(189, 176, 209, 0.2);
        }

        .btn-save {
            background-color: #cfc3df;
            color: #493d5c;
            border: none;
            padding: 9px 18px;
        }

        .btn-save:hover {
            background-color: #bdb0d1;
            color: #493d5c;
        }

        .btn-back {
            background-color: #eeeaf5;
            color: #625477;
            border: none;
            padding: 9px 18px;
        }

        .btn-back:hover {
            background-color: #dcd3eb;
            color: #514467;
        }

        .text-muted {
            color: #898390 !important;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h3>Eventify.</h3>

        <a href="{{ route('admin.events.index') }}">Dashboard</a>
        <a href="{{ route('admin.events.index') }}" class="active">Kelola Workshop</a>
        <a href="#">Transaksi</a>
        <a href="#">Pengguna</a>
    </div>

    <div class="main">
        <h2 class="fw-bold mb-2">Tambah Workshop</h2>
        <p class="text-muted mb-4">Masukkan informasi workshop baru.</p>

        <div class="content-card">

            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Workshop</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama workshop" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Jelaskan tentang workshop" required>{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control"
                           value="{{ old('category', 'Workshop') }}" required>
                    @error('category')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Tiket (Rp)</label>
                        <input type="number" name="price" class="form-control"
                               value="{{ old('price') }}" min="0" required>
                        @error('price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kuota Peserta</label>
                        <input type="number" name="quota" class="form-control"
                               value="{{ old('quota') }}" min="0" required>
                        @error('quota')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Workshop</label>
                    <input type="date" name="event_date" class="form-control"
                           value="{{ old('event_date') }}" required>
                    @error('event_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Workshop</label>
                    <input type="text" name="location" class="form-control"
                           value="{{ old('location') }}"
                           placeholder="Masukkan lokasi workshop" required>
                    @error('location')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Poster Workshop</label>
                    <input type="file" name="poster" class="form-control"
                           accept=".jpg,.jpeg,.png">
                    <small class="text-muted">Format JPG atau PNG, maksimal 2 MB.</small>
                    @error('poster')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-save">
                        Simpan Workshop
                    </button>

                    <a href="{{ route('admin.events.index') }}" class="btn btn-back">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
