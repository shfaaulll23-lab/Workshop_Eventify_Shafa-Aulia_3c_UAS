
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Workshop - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #faf9fc;
            font-family: "Times New Roman", serif;
            color: #444052;
        }

        .sidebar {
            width: 230px;
            min-height: 100vh;
            background: #eeeaf5;
            border-right: 1px solid #e5dfed;
            position: fixed;
            padding: 25px 18px;
        }

        .sidebar h3 {
            color: #77658f;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #514b5e;
            padding: 11px 14px;
            margin-bottom: 8px;
            border-radius: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #dcd3eb;
        }

        .main-content {
            margin-left: 230px;
            padding: 35px;
        }

        .content-card {
            background: white;
            padding: 30px;
            border: 1px solid #eeeaf2;
            border-radius: 8px;
        }

        .form-control,
        .form-select {
            border-color: #ddd5e8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #bdb0d1;
            box-shadow: 0 0 0 0.15rem rgba(189, 176, 209, 0.2);
        }

        .btn-save {
            background: #cfc3df;
            border: none;
            color: #40384c;
        }

        .btn-save:hover {
            background: #bdb0d1;
            color: #40384c;
        }

        .btn-back {
            background: #eeeaf5;
            color: #514b5e;
            border: none;
        }

        .btn-back:hover {
            background: #dcd3eb;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Eventify</h3>

    <a href="{{ route('admin.events.index') }}">Dashboard</a>
    <a href="{{ route('admin.events.index') }}" class="active">Kelola Workshop</a>
    <a href="#">Transaksi</a>
    <a href="#">Pengguna</a>
</div>

<div class="main-content">
    <h2 class="mb-2">Edit Workshop</h2>
    <p class="text-muted mb-4">Ubah informasi workshop yang sudah tersedia.</p>

    <div class="content-card">
        <form action="{{ route('admin.events.update', $event->id) }}"
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Workshop</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $event->name) }}" required>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea name="description" class="form-control"
                          rows="4" required>{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kategori</label>
                <input type="text" name="category" class="form-control"
                       value="{{ old('category', $event->category) }}" required>
                @error('category')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Harga Tiket (Rp)</label>
                    <input type="number" name="price" class="form-control"
                           value="{{ old('price', $event->price) }}" min="0" required>
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kuota</label>
                    <input type="number" name="quota" class="form-control"
                           value="{{ old('quota', $event->quota) }}" min="0" required>
                    @error('quota')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal Workshop</label>
                <input type="date" name="event_date" class="form-control"
                       value="{{ old('event_date', \Carbon\Carbon::parse($event->event_date)->format('Y-m-d')) }}"
                       required>
                @error('event_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Lokasi</label>
                <input type="text" name="location" class="form-control"
                       value="{{ old('location', $event->location) }}" required>
                @error('location')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Poster Workshop</label>

                @if($event->poster)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $event->poster) }}"
                             alt="Poster Workshop"
                             style="width: 150px; border-radius: 8px;">
                    </div>
                @endif

                <input type="file" name="poster" class="form-control"
                       accept=".jpg,.jpeg,.png">
                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti poster. Maksimal 2 MB.
                </small>

                @error('poster')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-save px-4">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.events.index') }}"
               class="btn btn-back px-4 ms-2">
                Kembali
            </a>

        </form>
    </div>
</div>

</body>
</html>
