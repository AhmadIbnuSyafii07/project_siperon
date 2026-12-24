<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HargaTbsController;
use App\Http\Controllers\Admin\KebijakanPinjamanController;
use App\Http\Controllers\Admin\KonfigurasiSistemController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\OperatorController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PetaniController;
use App\Http\Controllers\Admin\PinjamanController;
use App\Http\Controllers\Admin\VerifikasiPetaniController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'operator' => redirect()->route('operator.dashboard'),
        'petani' => redirect()->route('petani.dashboard'),
        default => redirect()->route('login'),
    };
})->name('home');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/petani', [AuthController::class, 'showPetaniAuth'])->name('petani');
    Route::post('/petani/login', [AuthController::class, 'loginPetani'])->name('petani.login');
    Route::post('/petani/register', [AuthController::class, 'registerPetani'])->name('petani.register');
    Route::post('/petani/otp/verify', [AuthController::class, 'verifyPetaniOtp'])->name('petani.otp.verify');
    Route::post('/petani/otp/resend', [AuthController::class, 'resendPetaniOtp'])->name('petani.otp.resend');
    Route::post('/petani/forgot-password', [AuthController::class, 'forgotPetaniPassword'])->name('petani.password.forgot');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/verifikasi-petani', [VerifikasiPetaniController::class, 'index'])->name('verifikasi-petani.index');
        Route::patch('/verifikasi-petani/{user}/setujui', [VerifikasiPetaniController::class, 'approve'])->name('verifikasi-petani.approve');
        Route::patch('/verifikasi-petani/{user}/tolak', [VerifikasiPetaniController::class, 'reject'])->name('verifikasi-petani.reject');

        // Modul Harga TBS (CRUD aktif)
        Route::get('/harga-tbs', [HargaTbsController::class, 'index'])->name('harga-tbs.index');
        Route::get('/harga-tbs/export', [HargaTbsController::class, 'export'])->name('harga-tbs.export');
        Route::post('/harga-tbs', [HargaTbsController::class, 'store'])->name('harga-tbs.store');
        Route::put('/harga-tbs/{hargaTbs}', [HargaTbsController::class, 'update'])->name('harga-tbs.update');
        Route::delete('/harga-tbs/{hargaTbs}', [HargaTbsController::class, 'destroy'])->name('harga-tbs.destroy');

        // Modul Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::get('/laporan/cetak', [LaporanController::class, 'print'])->name('laporan.print');

        // Modul lainnya
        Route::get('/petani', [PetaniController::class, 'index'])->name('petani.index');
        Route::get('/pinjaman', [PinjamanController::class, 'index'])->name('pinjaman.index');
        Route::get('/kebijakan-pinjaman', [KebijakanPinjamanController::class, 'index'])->name('kebijakan.index');
        Route::get('/operator', [OperatorController::class, 'index'])->name('operator.index');
        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::get('/log', [LogAktivitasController::class, 'index'])->name('log.index');
        Route::get('/konfigurasi', [KonfigurasiSistemController::class, 'index'])->name('konfigurasi.index');
    });

Route::middleware(['auth', 'role:operator'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Operator\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/antrean-booking', [\App\Http\Controllers\Operator\AntreanBookingController::class, 'index'])->name('antrean.index');
        Route::patch('/antrean-booking/{tiket}/status', [\App\Http\Controllers\Operator\AntreanBookingController::class, 'updateStatus'])->name('antrean.status');
        Route::get('/penimbangan-tbs', [\App\Http\Controllers\Operator\PenimbanganTbsController::class, 'index'])->name('penimbangan.index');
        Route::post('/penimbangan-tbs', [\App\Http\Controllers\Operator\PenimbanganTbsController::class, 'store'])->name('penimbangan.store');
        Route::put('/penimbangan-tbs/{tiket}', [\App\Http\Controllers\Operator\PenimbanganTbsController::class, 'update'])->name('penimbangan.update');
        Route::delete('/penimbangan-tbs/{tiket}', [\App\Http\Controllers\Operator\PenimbanganTbsController::class, 'destroy'])->name('penimbangan.destroy');

        Route::get('/sortasi-grading', [\App\Http\Controllers\Operator\SortasiGradingController::class, 'index'])->name('sortasi.index');
        Route::post('/sortasi-grading', [\App\Http\Controllers\Operator\SortasiGradingController::class, 'store'])->name('sortasi.store');
        Route::patch('/sortasi-grading/{tiket}', [\App\Http\Controllers\Operator\SortasiGradingController::class, 'update'])->name('sortasi.update');

        Route::get('/pembayaran-tbs', [\App\Http\Controllers\Operator\PembayaranTbsController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran-tbs/{tiket}/bayar', [\App\Http\Controllers\Operator\PembayaranTbsController::class, 'pay'])->name('pembayaran.pay');

        Route::get('/pencairan-pinjaman', [\App\Http\Controllers\Operator\PencairanPinjamanController::class, 'index'])->name('pinjaman.index');
        Route::post('/pencairan-pinjaman/{kode}/cairkan', [\App\Http\Controllers\Operator\PencairanPinjamanController::class, 'disburse'])->name('pinjaman.disburse');

        Route::get('/cicilan-manual', [\App\Http\Controllers\Operator\CicilanManualController::class, 'index'])->name('cicilan.index');
        Route::post('/cicilan-manual', [\App\Http\Controllers\Operator\CicilanManualController::class, 'store'])->name('cicilan.store');

        Route::get('/data-petani', [\App\Http\Controllers\Operator\DataPetaniController::class, 'index'])->name('petani.index');
        Route::post('/data-petani', [\App\Http\Controllers\Operator\DataPetaniController::class, 'store'])->name('petani.store');
        Route::put('/data-petani/{kode}', [\App\Http\Controllers\Operator\DataPetaniController::class, 'update'])->name('petani.update');

        Route::get('/riwayat-transaksi', [\App\Http\Controllers\Operator\RiwayatTransaksiController::class, 'index'])->name('riwayat.index');

        Route::get('/laporan-harian', [\App\Http\Controllers\Operator\LaporanHarianController::class, 'index'])->name('laporan.index');
        Route::get('/laporan-harian/export', [\App\Http\Controllers\Operator\LaporanHarianController::class, 'exportCsv'])->name('laporan.export');
    });

Route::middleware(['auth', 'role:petani'])
    ->prefix('petani')
    ->name('petani.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Petani\DashboardController::class, 'index'])
            ->name('dashboard');

        $comingSoon = fn (string $modul) => fn () => redirect()
            ->route('petani.dashboard')
            ->with('petani_notice', "Modul {$modul} belum diaktifkan pada tahap ini.");

        Route::get('/kebun', $comingSoon('Kebun Saya'))->name('kebun.index');
        Route::get('/harga-tbs', $comingSoon('Info Harga TBS'))->name('harga.index');
        Route::get('/booking', $comingSoon('Booking Jual'))->name('booking.index');
        Route::get('/riwayat', $comingSoon('Riwayat Penjualan'))->name('riwayat.index');

        Route::get('/pinjaman/simulasi', $comingSoon('Simulasi Pinjaman'))->name('pinjaman.simulasi');
        Route::get('/pinjaman/ajukan', $comingSoon('Ajukan Pinjaman'))->name('pinjaman.ajukan');
        Route::get('/pinjaman/saya', $comingSoon('Pinjaman Saya'))->name('pinjaman.index');
        Route::get('/pinjaman/cicilan', $comingSoon('Potongan & Cicilan'))->name('pinjaman.cicilan');

        Route::get('/kabar/pengumuman', $comingSoon('Pengumuman'))->name('pengumuman.index');
        Route::get('/kabar/notifikasi', $comingSoon('Notifikasi'))->name('notifikasi.index');
        Route::get('/akun', $comingSoon('Akun Petani'))->name('akun.index');
    });