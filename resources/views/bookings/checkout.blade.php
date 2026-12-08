
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Eventify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5fc;
            font-family: "Times New Roman", serif;
            color: #383344;
        }

        .checkout-card {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .title {
            color: #8b78b8;
            font-weight: bold;
        }

        .total {
            font-size: 25px;
            font-weight: bold;
            color: #8b78b8;
        }

        .btn-lavender {
            background: #9b87c5;
            color: white;
            border: none;
            padding: 12px;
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
    <div class="checkout-card">

        <h2 class="text-center title mb-4">Checkout Eventify</h2>

        <h4>{{ $booking->event->name }}</h4>
        <p class="text-muted">{{ $booking->event->category }}</p>

        <hr>

        <p>
            <strong>Nama Pemesan:</strong><br>
            {{ auth()->user()->name }}
        </p>

        <p>
            <strong>Jumlah Tiket:</strong><br>
            {{ $booking->quantity }} tiket
        </p>

        <p>
            <strong>Harga per Tiket:</strong><br>
            Rp {{ number_format($booking->event->price, 0, ',', '.') }}
        </p>

        <hr>

        <p class="total">
            Total Pembayaran:
            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
        </p>

        @if($booking->payment_status === 'paid')

            <p class="text-muted">
                Status Pembayaran:
                <span class="badge bg-success">Lunas</span>
            </p>

            <div class="alert alert-success text-center">
                <h5>Pembayaran Berhasil!</h5>
                Tiket workshop kamu sudah berhasil dipesan.
            </div>

            <p>
                <strong>Metode Pembayaran:</strong><br>
                {{ $booking->payment_method === 'bank_transfer' ? 'Transfer Bank' : ($booking->payment_method === 'e_wallet' ? 'E-Wallet' : 'QRIS') }}
            </p>

        @else

            <p class="text-muted">
                Status Pembayaran:
                <span class="badge bg-warning text-dark">
                    Menunggu Pembayaran
                </span>
            </p>

            @if($errors->has('payment'))
                <div class="alert alert-danger">
                    {{ $errors->first('payment') }}
                </div>
            @endif

            <form action="{{ route('bookings.pay', $booking->id) }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Metode Pembayaran
                    </label>

                    <select name="payment_method" class="form-select" required>
                        <option value="">Pilih Metode Pembayaran</option>
                        <option value="bank_transfer">Transfer Bank (Simulasi)</option>
                        <option value="e_wallet">E-Wallet (Simulasi)</option>
                        <option value="qris">QRIS (Simulasi)</option>
                    </select>
                </div>

                <div class="alert alert-info">
                    Ini merupakan simulasi pembayaran untuk keperluan proyek UAS.
                </div>

                <button type="submit" class="btn btn-lavender w-100">
                    Bayar Sekarang
                </button>

            </form>

        @endif

        <div class="text-center mt-3">
            <a href="{{ route('bookings.create', $booking->event_id) }}"
               class="text-decoration-none">
                Kembali
            </a>
        </div>

    </div>
</div>

</body>
</html>
