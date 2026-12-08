
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Models\Event;
use App\Models\Booking;

// HALAMAN UTAMA
Route::get('/', function () {
    $events = Event::latest()->get();

    return view('welcome', compact('events'));
});

// DASHBOARD PENGUNJUNG
Route::get('/dashboard', function () {
    $bookings = Booking::with('event')
        ->where('user_id', auth()->id())
        ->latest()
        ->take(3)
        ->get();

    return view('dashboard', compact('bookings'));
})->middleware(['auth', 'verified'])->name('dashboard');

// AREA KHUSUS ADMIN
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // KELOLA WORKSHOP
        Route::resource('/events', EventController::class);

        // KELOLA TRANSAKSI ADMIN
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        // KELOLA DATA PENGGUNA
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');
    });

// DETAIL WORKSHOP PENGUNJUNG
Route::get('/workshops/{event}', [EventController::class, 'show'])
    ->name('workshops.show');

// PEMESANAN DAN PROFIL PENGGUNA
Route::middleware('auth')->group(function () {

    // PEMESANAN WORKSHOP
    Route::get('/workshops/{event}/book', [BookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/workshops/{event}/book', [BookingController::class, 'store'])
        ->name('bookings.store');

    // CHECKOUT
    Route::get('/bookings/{booking}/checkout', [BookingController::class, 'checkout'])
        ->name('bookings.checkout');

    // PEMBAYARAN
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])
        ->name('bookings.pay');

    // RIWAYAT TRANSAKSI PENGUNJUNG
    Route::get('/my-bookings', [BookingController::class, 'history'])
        ->name('bookings.history');

    // DETAIL E-TICKET
    Route::get('/my-bookings/{booking}/ticket', [BookingController::class, 'ticket'])
        ->name('bookings.ticket');

    // PROFIL PENGGUNA
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// AUTHENTICATION
require __DIR__.'/auth.php';
