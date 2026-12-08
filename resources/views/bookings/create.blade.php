
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Workshop - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5fc;
            font-family: "Times New Roman", serif;
            color: #383344;
        }

        .booking-card {
            max-width: 650px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .btn-lavender {
            background: #9b87c5;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
        }

        .btn-lavender:hover {
            background: #8069b0;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="booking-card">

        <h2 class="text-center mb-4">Pemesanan Workshop</h2>

        <h4>{{ $event->name }}</h4>
        <p class="text-muted">{{ $event->category }}</p>

        <hr>

        <p>
            <strong>Harga Tiket:</strong><br>
            Rp {{ number_format($event->price, 0, ',', '.') }}
        </p>

        <p><strong>Lokasi:</strong> {{ $event->location }}</p>

        <p><strong>Sisa Kuota:</strong> {{ $event->quota }} tiket</p>

        <form action="{{ route('bookings.store', $event->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Jumlah Tiket</label>

                <input
                    type="number"
                    name="quantity"
                    class="form-control"
                    min="1"
                    max="{{ min(10, $event->quota) }}"
                    value="{{ old('quantity', 1) }}"
                    required
                >

                @error('quantity')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-lavender w-100">
                Lanjutkan Pemesanan
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('workshops.show', $event->id) }}"
               class="text-decoration-none">
                Kembali ke Detail Workshop
            </a>
        </div>

    </div>
</div>

</body>
</html>
