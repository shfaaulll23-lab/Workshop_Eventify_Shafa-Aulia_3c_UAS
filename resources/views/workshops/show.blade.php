
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Workshop - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Times New Roman", serif;
            background-color: #f8f7fc;
            color: #383344;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .brand {
            color: #8b78b8;
            font-weight: bold;
            font-size: 26px;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .poster {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 15px;
        }

        .btn-lavender {
            background-color: #9b88c9;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
        }

        .btn-lavender:hover {
            background-color: #806caf;
            color: white;
        }

        .price {
            color: #8b78b8;
            font-size: 27px;
            font-weight: bold;
        }

        footer {
            background: white;
            margin-top: 60px;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand brand" href="/">Eventify</a>

        <div class="ms-auto">
            <a href="/" class="text-decoration-none text-dark">
                Kembali ke Home
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="detail-card">
        <div class="row g-4">

            <div class="col-md-5">
                @if($event->poster)
                    <img
                        src="{{ asset('storage/' . $event->poster) }}"
                        class="poster"
                        alt="{{ $event->name }}"
                    >
                @else
                    <div class="poster d-flex align-items-center justify-content-center bg-light">
                        <span style="font-size: 80px;">🎓</span>
                    </div>
                @endif
            </div>

            <div class="col-md-7">
                <span class="badge text-bg-light mb-3">
                    {{ $event->category }}
                </span>

                <h1 class="fw-bold">{{ $event->name }}</h1>

                <p class="text-muted mt-3">
                    {{ $event->description }}
                </p>

                <hr>

                <p>
                    <strong>Tanggal Workshop:</strong><br>
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}
                </p>

                <p>
                    <strong>Lokasi:</strong><br>
                    {{ $event->location }}
                </p>

                <p>
                    <strong>Sisa Kuota:</strong><br>
                    {{ $event->quota }} peserta
                </p>

                <p class="mb-4">
                    <strong>Harga Tiket:</strong><br>
                    <span class="price">
                        Rp {{ number_format($event->price, 0, ',', '.') }}
                    </span>
                </p>

                @if($event->quota > 0)
                    <a
                        href="{{ route('bookings.create', $event->id) }}"
                        class="btn btn-lavender"
                    >
                        Pesan Sekarang
                    </a>
                @else
                    <button class="btn btn-secondary" disabled>
                        Kuota Habis
                    </button>
                @endif

                <a href="/" class="btn btn-outline-secondary ms-2">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>

<footer>
    <p class="mb-0">© 2026 Eventify. Temukan Workshop, Kembangkan Potensimu.</p>
</footer>

</body>
</html>
