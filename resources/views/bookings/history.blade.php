
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5fc;
            font-family: "Times New Roman", serif;
            color: #383344;
        }

        .page-title {
            color: #8b78b8;
            font-weight: bold;
        }

        .history-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .btn-lavender {
            background: #9b87c5;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            text-decoration: none;
        }

        .btn-lavender:hover {
            background: #8069b0;
            color: white;
        }

        .btn-ticket {
            background: #6b9b78;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            text-decoration: none;
        }

        .btn-ticket:hover {
            background: #527e5e;
            color: white;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="page-title">Riwayat Transaksi</h2>
        <p class="text-muted">
            Lihat semua riwayat pemesanan tiket workshop kamu di Eventify.
        </p>
    </div>

    @if($bookings->count() > 0)

        @foreach($bookings as $booking)

            <div class="history-card">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                    <div>
                        <h4 class="page-title">
                            {{ $booking->event->name }}
                        </h4>

                        <p class="text-muted mb-2">
                            {{ $booking->event->category }}
                        </p>
                    </div>

                    @if($booking->payment_status === 'paid')
                        <span class="badge bg-success">Lunas</span>
                    @else
                        <span class="badge bg-warning text-dark">
                            Menunggu Pembayaran
                        </span>
                    @endif

                </div>

                <hr>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <strong>Jumlah Tiket</strong>
                        <p>{{ $booking->quantity }} tiket</p>
                    </div>

                    <div class="col-md-4 mb-3">
                        <strong>Total Pembayaran</strong>
                        <p>
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="col-md-4 mb-3">
                        <strong>Metode Pembayaran</strong>
                        <p>
                            @if($booking->payment_method === 'bank_transfer')
                                Transfer Bank
                            @elseif($booking->payment_method === 'e_wallet')
                                E-Wallet
                            @elseif($booking->payment_method === 'qris')
                                QRIS
                            @else
                                Belum dipilih
                            @endif
                        </p>
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <small class="text-muted">
                        Tanggal pemesanan:
                        {{ $booking->created_at->format('d-m-Y H:i') }}
                    </small>

                    <div class="d-flex gap-2 flex-wrap">

                        @if($booking->payment_status === 'paid')
                            <a href="{{ route('bookings.ticket', $booking->id) }}"
                               class="btn-ticket">
                                Lihat Tiket
                            </a>
                        @else
                            <a href="{{ route('bookings.checkout', $booking->id) }}"
                               class="btn-lavender">
                                Lanjutkan Pembayaran
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        @endforeach

    @else

        <div class="history-card text-center py-5">
            <h4>Belum Ada Transaksi</h4>
            <p class="text-muted">
                Kamu belum memiliki riwayat pemesanan workshop.
            </p>

            <a href="{{ url('/') }}" class="btn-lavender">
                Lihat Workshop
            </a>
        </div>

    @endif

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="text-decoration-none">
            Kembali ke Halaman Utama
        </a>
    </div>

</div>

</body>
</html>
