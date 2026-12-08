
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5fc;
            font-family: "Times New Roman", serif;
            color: #393344;
        }

        .ticket-card {
            max-width: 650px;
            margin: 50px auto;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .ticket-header {
            background: #8063a3;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .ticket-body {
            padding: 30px;
        }

        .ticket-title {
            color: #8063a3;
            font-weight: bold;
        }

        .ticket-code {
            background: #f0eaf8;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #684c89;
            letter-spacing: 2px;
        }

        .ticket-info {
            padding: 12px 0;
            border-bottom: 1px dashed #d8cce7;
        }

        .btn-lavender {
            background: #8063a3;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-lavender:hover {
            background: #684c89;
            color: white;
        }

        .ticket-footer {
            background: #f5f0fa;
            padding: 20px;
            text-align: center;
            color: #776b85;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="ticket-card">

        <div class="ticket-header">
            <h2 class="fw-bold mb-1">EVENTIFY.</h2>
            <p class="mb-3">Workshop & Event Ticket</p>

            <span class="badge bg-success fs-6">PEMBAYARAN LUNAS</span>

            <h2 class="mt-3 mb-0">E-TICKET</h2>
        </div>

        <div class="ticket-body">

            <div class="ticket-code mb-4">
                KODE TIKET: EVT-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
            </div>

            <h3 class="ticket-title mb-4">
                {{ $booking->event->name }}
            </h3>

            <div class="ticket-info">
                <strong>Nama Peserta</strong>
                <div>{{ $booking->user->name }}</div>
            </div>

            <div class="ticket-info">
                <strong>Email Peserta</strong>
                <div>{{ $booking->user->email }}</div>
            </div>

            <div class="ticket-info">
                <strong>Kategori Workshop</strong>
                <div>{{ $booking->event->category }}</div>
            </div>

            <div class="ticket-info">
                <strong>Tanggal Workshop</strong>
                <div>
                    {{ \Carbon\Carbon::parse($booking->event->event_date)->format('d F Y') }}
                </div>
            </div>

            <div class="ticket-info">
                <strong>Lokasi Workshop</strong>
                <div>{{ $booking->event->location }}</div>
            </div>

            <div class="ticket-info">
                <strong>Jumlah Tiket</strong>
                <div>{{ $booking->quantity }} tiket</div>
            </div>

            <div class="ticket-info">
                <strong>Total Pembayaran</strong>
                <div>
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </div>
            </div>

            <div class="ticket-info">
                <strong>Metode Pembayaran</strong>
                <div>
                    @if($booking->payment_method === 'bank_transfer')
                        Transfer Bank
                    @elseif($booking->payment_method === 'e_wallet')
                        E-Wallet
                    @elseif($booking->payment_method === 'qris')
                        QRIS
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="ticket-info border-0">
                <strong>Status Tiket</strong>
                <div class="text-success fw-bold">LUNAS - VALID</div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('bookings.history') }}" class="btn-lavender">
                    Kembali ke Riwayat Transaksi
                </a>
            </div>

        </div>

        <div class="ticket-footer">
            <strong>Terima kasih telah memesan tiket di Eventify!</strong>
            <p class="mb-0">Tunjukkan halaman tiket ini kepada panitia saat acara.</p>
        </div>

    </div>

</div>

</body>
</html>
