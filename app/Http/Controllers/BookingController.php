<?php


namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Menampilkan halaman pemesanan
    public function create(Event $event)
    {
        return view('bookings.create', compact('event'));
    }

    // Menyimpan data pemesanan
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        if ($validated['quantity'] > $event->quota) {
            return back()->withErrors([
                'quantity' => 'Jumlah tiket melebihi kuota yang tersedia.'
            ])->withInput();
        }

        $totalPrice = $event->price * $validated['quantity'];

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'event_id' => $event->id,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'payment_status' => 'pending',
        ]);

        return redirect()->route('bookings.checkout', $booking->id);
    }

    // Menampilkan halaman checkout
    public function checkout(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        return view('bookings.checkout', compact('booking'));
    }

    // Memproses pembayaran simulasi
    public function pay(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'payment_method' => 'required|in:bank_transfer,e_wallet,qris',
        ]);

        DB::transaction(function () use ($booking, $validated) {

            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBooking->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini sudah dibayar.'
                ]);
            }

            $event = Event::whereKey($lockedBooking->event_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($event->quota < $lockedBooking->quantity) {
                throw ValidationException::withMessages([
                    'payment' => 'Maaf, kuota workshop sudah tidak mencukupi.'
                ]);
            }

            $event->decrement('quota', $lockedBooking->quantity);

            $lockedBooking->update([
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
            ]);
        });

        return redirect()
            ->route('bookings.checkout', $booking->id)
            ->with('success', 'Pembayaran berhasil! Tiket workshop kamu sudah dipesan.');
    }

    // Menampilkan riwayat transaksi pengunjung
    public function history(Request $request)
    {
        $bookings = Booking::with('event')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('bookings.history', compact('bookings'));
    }

    // Menampilkan detail e-ticket
    public function ticket(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        abort_unless($booking->payment_status === 'paid', 403);

        $booking->load(['user', 'event']);

        return view('bookings.ticket', compact('booking'));
    }
}


