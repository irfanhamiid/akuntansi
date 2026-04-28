<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AkunPairingController;
use App\Http\Controllers\ArusKasController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\BukuBesarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\LabaRugiController;
use App\Http\Controllers\NeracaController;
use App\Http\Controllers\PeriodeAkuntansiController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('forgot-password',[PasswordResetLinkController::class,'create'])->name('forgot-password');
Route::post('send-link',[PasswordResetLinkController::class,'store'])->name('send-link');
Route::post('password-store',[NewPasswordController::class,'store'])->name('password.store');

Route::middleware(['auth'])->group(function () {
    Route::get('verify-otp', [OtpController::class, 'index'])->name('otp.form');
    Route::post('verify-otp', [OtpController::class, 'verify'])->name('otp.verify');
    Route::get('perusahaan-create', [PerusahaanController::class, 'create'])->name('perusahaan.create');
    Route::post('perusahaan-store', [PerusahaanController::class, 'store'])->name('perusahaan.store');
    Route::post('perusahaan-update/{id}', [PerusahaanController::class, 'update'])->name('perusahaan.update');
});


Route::middleware(['auth', 'role:owner,admin'])->group(function () {
    Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
    // PROFILE
    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('profile-update/{id}', [ProfileController::class, 'updates'])->name('profile-update');
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('user-list', [UserController::class, 'index'])->name('user.list');
    Route::get('user-data', [UserController::class, 'data'])->name('user.data');
    Route::get('user-create', [UserController::class, 'create'])->name('user.create');
    Route::get('user-edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::get('user-delete/{id}', [UserController::class, 'destroy'])->name('user.delete');
    Route::get('user/{id}', [UserController::class, 'show'])->name('user.show');
    Route::post('user-store', [UserController::class, 'store'])->name('user.store');
    Route::put('user/{id}', [UserController::class, 'update'])->name('user.update');
    // LABA RUGI
    Route::get('laporan-laba-rugi', [LabaRugiController::class, 'index'])->name('laporan-laba-rugi');
    Route::get('laporan-laba-rugi/export', [LabaRugiController::class, 'export'])->name('laporan-laba-rugi.export');
    // NERACA BALANCE
    Route::get('laporan-neraca-balance', [NeracaController::class, 'balance'])->name('laporan-neraca-balance');
    Route::get('laporan-neraca-neraca/export', [NeracaController::class, 'exportBalance'])->name('laporan-neraca-balance.export');
    // ARUS KAS
    Route::get('laporan-arus-kas', [ArusKasController::class, 'index'])->name('laporan-arus-kas');
    Route::get('laporan-arus-kas/export', [ArusKasController::class, 'export'])->name('laporan-arus-kas.export');
    // PROFILE PERUSAHAAN
    Route::get('profil-perusahaan', [PerusahaanController::class, 'index'])->name('profil-perusahaan');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // PERIODE
    Route::get('periode-list', [PeriodeAkuntansiController::class, 'index'])->name('periode.list');
    Route::get('periode-data', [PeriodeAkuntansiController::class, 'data'])->name('periode.data');
    Route::get('periode-delete/{id}', [PeriodeAkuntansiController::class, 'destroy'])->name('periode.delete');
    Route::get('periode/{id}', [PeriodeAkuntansiController::class, 'show'])->name('periode.show');
    Route::post('periode-store', [PeriodeAkuntansiController::class, 'store'])->name('periode.store');
    Route::put('periode/{id}', [PeriodeAkuntansiController::class, 'update'])->name('periode.update');
    // AKUN
    Route::get('akun-list', [AkunController::class, 'index'])->name('akun.list');
    Route::get('akun-data', [AkunController::class, 'data'])->name('akun.data');
    Route::get('akun-delete/{id}', [AkunController::class, 'destroy'])->name('akun.delete');
    Route::get('akun/{id}', [AkunController::class, 'show'])->name('akun.show');
    Route::post('akun-store', [AkunController::class, 'store'])->name('akun.store');
    Route::put('akun/{id}', [AkunController::class, 'update'])->name('akun.update');
    // TRANSAKSI
    Route::get('transaksi-list', [TransaksiController::class, 'index'])->name('transaksi.list');
    Route::get('transaksi-data', [TransaksiController::class, 'data'])->name('transaksi.data');
    Route::get('transaksi-delete/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.delete');
    Route::get('transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('transaksi-store', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::put('transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
    // JURNAL UMUM
    Route::get('jurnal-umum', [JurnalController::class, 'index'])->name('jurnal.umum');
    Route::get('jurnal-umum-data', [JurnalController::class, 'jurnalUmumData'])->name('jurnal-umum.data');
    Route::get('/jurnal-umum/export', [JurnalController::class, 'export'])->name('jurnal-umum.export');
    // BUKU BESAR
    Route::get('buku-besar', [BukuBesarController::class, 'index'])->name('buku-besar');
    Route::get('buku-besar-akun/{akunId}', [BukuBesarController::class, 'show'])->name('buku-besar-akun');
    Route::get('buku-besar-data/{akunId}', [BukuBesarController::class, 'data'])->name('buku-besar.data');
    Route::get('/buku-besar/{akunId}/export', [BukuBesarController::class, 'export'])->name('buku-besar.export');
    // NERACA SALDO
    Route::get('neraca-saldo', [NeracaController::class, 'index'])->name('neraca-saldo');
    Route::get('neraca-saldo.data', [NeracaController::class, 'data'])->name('neraca-saldo.data');
    Route::get('/neraca-saldo/export', [NeracaController::class, 'exportSaldo'])->name('neraca-saldo.export');
    // LABA RUGI
    Route::get('laba-rugi', [LabaRugiController::class, 'index'])->name('laba-rugi');
    Route::get('laba-rugi-data', [LabaRugiController::class, 'data'])->name('laba-rugi.data');
    Route::get('/laba-rugi/export', [LabaRugiController::class, 'export'])->name('laba-rugi.export');
    // NERACA BALANCE (Balance Sheet)
    Route::get('neraca-balance', [NeracaController::class, 'balance'])->name('neraca-balance');
    Route::get('/neraca/export', [NeracaController::class, 'exportBalance'])->name('neraca-balance.export');
    // ARUS KAS (Cashflow)
    Route::get('arus-kas', [ArusKasController::class, 'index'])->name('arus-kas');
    Route::get('arus-kas/export', [ArusKasController::class, 'export'])->name('arus-kas.export');
    // PAIRING AKUN
    Route::get('pairing-list', [AkunPairingController::class, 'index'])->name('pairing.list');
    Route::get('pairing-data', [AkunPairingController::class, 'data'])->name('pairing.data');
    Route::get('pairing-delete/{id}', [AkunPairingController::class, 'destroy'])->name('pairing.delete');
    Route::get('pairing/{id}', [AkunPairingController::class, 'show'])->name('pairing.show');
    Route::post('pairing-store', [AkunPairingController::class, 'store'])->name('pairing.store');
    Route::put('pairing/{id}', [AkunPairingController::class, 'update'])->name('pairing.update');
});
require __DIR__ . '/auth.php';
