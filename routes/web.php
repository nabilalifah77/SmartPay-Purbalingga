<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentCardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QrNfcController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;

// ── Redirect root ke login ─────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

Route::get('/payment/nfc', function () {
    return view('payment.nfc');
});

// ── Auth (guest only) ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // SSO Provider Redirect & Callback
    Route::get('/sso/{provider}',          [AuthController::class, 'ssoRedirect'])->name('sso.redirect')
         ->where('provider', 'govid|nik|dukcapil');
    Route::get('/sso/{provider}/callback', [AuthController::class, 'ssoCallback'])->name('sso.callback')
         ->where('provider', 'govid|nik|dukcapil');

    // Password reset
    Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
});

// ── NFC Login (AJAX, tidak perlu auth) ────────────────────────
Route::post('/nfc-login', [AuthController::class, 'nfcLogin'])->name('nfc.login');

// ── Dashboard (Halaman Utama Setelah Login) ──────────────────
// Dipindahkan ke luar middleware 'auth' sementara agar simulasi lancar
Route::get('/dashboard', [PaymentController::class, 'index'])->name('dashboard');

// ── Authenticated Only ──────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // ── Payment Card ───────────────────────────────────────────
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/',             [PaymentCardController::class, 'index'])->name('index');
        Route::get('/{card}',       [PaymentCardController::class, 'show'])->name('show');
    });

    // Card actions
    Route::prefix('cards')->name('cards.')->group(function () {
        Route::post('/{card}/topup',        [PaymentCardController::class, 'topUp'])->name('topup');
        Route::post('/{card}/pay',          [PaymentCardController::class, 'pay'])->name('pay');
        Route::post('/{card}/toggle-block', [PaymentCardController::class, 'toggleBlock'])->name('toggle-block');
        Route::post('/{card}/set-pin',      [PaymentCardController::class, 'setPin'])->name('set-pin');
    });

    // ── Transaction History ────────────────────────────────────
    Route::prefix('history')->name('history.')->group(function () {
        Route::get('/',        [TransactionController::class, 'index'])->name('index');
        Route::get('/{trxId}', [TransactionController::class, 'show'])->name('show');
    });

    // ── QR & NFC ───────────────────────────────────────────────
    Route::prefix('qr')->name('qr.')->group(function () {
        Route::get('/',              [QrNfcController::class, 'index'])->name('index');
        Route::post('/generate',     [QrNfcController::class, 'generate'])->name('generate');
        Route::post('/scan',         [QrNfcController::class, 'scan'])->name('scan');
        Route::post('/nfc-read',     [QrNfcController::class, 'nfcRead'])->name('nfc-read');
    });

    // ── Voucher & Promo ────────────────────────────────────────
    Route::prefix('voucher')->name('voucher.')->group(function () {
        Route::get('/',              [VoucherController::class, 'index'])->name('index');
        Route::post('/redeem/{id}',  [VoucherController::class, 'redeem'])->name('redeem');
        Route::post('/redeem-code',  [VoucherController::class, 'redeemCode'])->name('redeem-code');
    });

    // ── Profile ────────────────────────────────────────────────
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/',      [ProfileController::class, 'index'])->name('index');
        Route::put('/',      [ProfileController::class, 'update'])->name('update');
        Route::post('/photo',[ProfileController::class, 'updatePhoto'])->name('photo');
    });
});