
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventify - Temukan Workshop Favoritmu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #faf9fc;
            font-family: "Times New Roman", serif;
            color: #444052;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #eeeaf2;
            padding: 15px 0;
        }

        .navbar-brand {
            color: #77658f;
            font-size: 27px;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #625477;
        }

        .nav-link {
            color: #625a6d;
            font-size: 17px;
            margin-left: 15px;
        }

        .nav-link:hover {
            color: #77658f;
        }

        .btn-login {
            background-color: #eeeaf5;
            color: #625477;
            border-radius: 7px;
            padding: 8px 20px;
        }

        .btn-login:hover {
            background-color: #ddd5e9;
            color: #493d5c;
        }

        .hero {
            background: linear-gradient(120deg, #eeeaf5, #f8f5fb);
            padding: 85px 0;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
            color: #554568;
            line-height: 1.2;
        }

        .hero p {
            color: #756d80;
            font-size: 19px;
            margin-top: 20px;
        }

        .btn-hero {
            background-color: #cfc3df;
            color: #493d5c;
            padding: 11px 25px;
            border: none;
            border-radius: 7px;
            margin-top: 15px;
        }

        .btn-hero:hover {
            background-color: #bdb0d1;
            color: #493d5c;
        }

        .section-title {
            color: #554568;
            font-weight: bold;
        }

        .workshop-card {
            background-color: #ffffff;
            border: 1px solid #eeeaf2;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            transition: 0.2s;
        }

        .workshop-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 18px rgba(100, 80, 120, 0.10);
        }

        .workshop-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background-color: #eeeaf5;
        }

        .card-body {
            padding: 20px;
        }

        .category {
            display: inline-block;
            background-color: #eeeaf5;
            color: #77658f;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .workshop-card h5 {
            color: #554568;
            font-weight: bold;
            margin-top: 12px;
        }

        .price {
            color: #77658f;
            font-size: 19px;
            font-weight: bold;
        }

        .btn-detail {
            display: block;
            background-color: #cfc3df;
            color: #493d5c;
            border: none;
            width: 100%;
            padding: 9px;
            border-radius: 6px;
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
        }

        .btn-detail:hover {
            background-color: #bdb0d1;
            color: #493d5c;
        }

        .empty-card {
            background-color: #ffffff;
            border: 1px solid #eeeaf2;
            border-radius: 10px;
            padding: 45px 20px;
        }

        footer {
            background-color: #eeeaf5;
            color: #756d80;
            padding: 22px 0;
            margin-top: 60px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/">Eventify.</a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#workshop">Workshop</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Kami</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a href="{{ route('bookings.history') }}" class="nav-link">
                                Riwayat Transaksi
                            </a>
                        </li>

                        <li class="nav-item">
                            <span class="nav-link">
                                Halo, {{ auth()->user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-login ms-2">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-login ms-3">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-hero ms-2">
                                Daftar
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-7">
                    <h1>
                        Temukan Workshop,<br>
                        Mulai Kembangkan Potensimu!
                    </h1>

                    <p>
                        Temukan berbagai workshop menarik untuk menambah
                        pengetahuan, mengembangkan keterampilan, dan mendapatkan
                        pengalaman baru bersama Eventify.
                    </p>

                    <a href="#workshop" class="btn btn-hero">
                        Jelajahi Workshop
                    </a>
                </div>

                <div class="col-md-5 text-center mt-4 mt-md-0">
                    <div style="font-size: 115px;">🎓</div>

                    <h4 style="color: #77658f;">
                        Learn. Grow. Experience.
                    </h4>
                </div>

            </div>
        </div>
    </section>


    <!-- WORKSHOP SECTION -->
    <section class="container py-5" id="workshop">

        <div class="text-center mb-5">
            <h2 class="section-title">Workshop Pilihan</h2>

            <p class="text-muted">
                Temukan workshop yang sesuai dengan minat dan kebutuhanmu.
            </p>
        </div>

        <div class="row g-4">

            @forelse($events as $event)

                <div class="col-md-6 col-lg-4">
                    <div class="workshop-card">

                        @if($event->poster)

                            <img
                                src="{{ asset('storage/' . $event->poster) }}"
                                alt="{{ $event->name }}"
                            >

                        @else

                            <div class="d-flex align-items-center justify-content-center"
                                 style="height: 190px; background: #eeeaf5; font-size: 60px;">
                                🎓
                            </div>

                        @endif

                        <div class="card-body">

                            <span class="category">
                                {{ $event->category }}
                            </span>

                            <h5>{{ $event->name }}</h5>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($event->description, 90) }}
                            </p>

                            <p class="mb-1">
                                📅
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            </p>

                            <p class="mb-2">
                                📍 {{ $event->location }}
                            </p>

                            <div class="price">
                                Rp {{ number_format($event->price, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('workshops.show', $event->id) }}"
                               class="btn-detail">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="empty-card text-center">

                        <div style="font-size: 55px;">🎓</div>

                        <h4 class="section-title mt-3">
                            Belum Ada Workshop
                        </h4>

                        <p class="text-muted mb-0">
                            Workshop terbaru akan segera tersedia.
                            Silakan kunjungi kembali nanti.
                        </p>

                    </div>
                </div>

            @endforelse

        </div>
    </section>


    <!-- ABOUT SECTION -->
    <section class="container py-4 text-center" id="tentang">

        <h2 class="section-title">Tentang Eventify</h2>

        <p class="text-muted mt-3 mx-auto" style="max-width: 650px;">
            Eventify merupakan platform pemesanan tiket workshop yang
            memudahkan pengguna menemukan dan mengikuti berbagai kegiatan
            pembelajaran serta pengembangan keterampilan.
        </p>

    </section>


    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p class="mb-0">
                © 2026 Eventify. All Rights Reserved.
            </p>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
