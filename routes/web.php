<?php

use Illuminate\Support\Facades\Route;

// Import Controller User Area
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartnerController;

/*
|--------------------------------------------------------------------------
| Rute Halaman Statis / Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tentang', function () {
    return view('about');
})->name('about');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog');

Route::get('/bantuan', function () {
    return view('bantuan');
})->name('help');

/*
|--------------------------------------------------------------------------
| Route Area User (Event & Transaksi)
|--------------------------------------------------------------------------
*/

Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/my-ticket', [EventController::class, 'ticket'])->name('ticket');
Route::get('/checkout', [EventController::class, 'checkout'])->name('checkout');
Route::post('/payment/process', [EventController::class, 'processPayment'])->name('payment.process');
/*
|--------------------------------------------------------------------------
| Route Area Admin (Grup dengan Prefix 'admin')
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // URL: /admin/dashboard -> name: admin.dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // URL: /admin/events -> name: admin.events
    Route::get('/events', [AdminEventController::class, 'index'])->name('events');

    // URL: /admin/categories -> name: admin.categories.index
    Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);

    // URL: /admin/partners -> name: admin.partners.index
    Route::resource('partners', PartnerController::class)->except(['show', 'create', 'edit']);

    // URL: /admin/transactions -> name: admin.transactions
    Route::get('/transactions', function () {
        return view('admin.transactions');
    })->name('transactions');

});
