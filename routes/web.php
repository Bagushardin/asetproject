<?php


use App\Models\Lokasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenghapusanAsetController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\StatusPengadaanController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;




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


Auth::routes();


// Route::get('/unauthorized', function () {
//     session()->flash('unauth', true);
//     return redirect()->route('login');
// })->name('unauthorized');


// Route::get('/unauthorized', function () {
//     return view('auth.unauthorized'); 
// })->name('unauthorized');



Route::get('/forgot-password', [ForgotPasswordController::class, 'showVerifyEmailForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'verifyEmail'])->name('password.verify');
    Route::get('/reset-password/form', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');


Route::middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    

    Route::get('/home', [GrafikController::class, 'index']);

    Route::resource('/barang', BarangController::class);
    Route::resource('/barang/data', BarangController::class);
    Route::resource('/kategori', KategoriController::class);
    Route::resource('/lokasi', LokasiController::class);
    Route::delete('/lokasi/{id_lokasi}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');
    Route::resource('/satuan', SatuanController::class);

    Route::resource('/laporan', LaporanController::class);
    Route::get('cetak', [LaporanController::class, 'cetak'])->name('cetak');
    Route::get('/statistik', [StatistikController::class, 'index']);
    Route::get('/label', [LabelController::class, 'index']);
    Route::get('/label/ruangan', [LabelController::class, 'labelRuangan'])->name('label.ruangan');
    Route::get('/label/ruangan/cetak/{lokasi_id}', [LabelController::class, 'cetakLabelRuangan'])->name('label.ruangan.cetak');

    Route::get('/keuangan/laporan-keuangan', [KeuanganController::class, 'cetakLaporanKeuangan']);
    Route::resource('/keuangan', KeuanganController::class);

    Route::resource('/penghapusan-aset', PenghapusanAsetController::class);
    Route::PUT('/penghapusan-aset/restore/{id}', [PenghapusanAsetController::class, 'restore']);

    Route::get('/reset-password', [ResetPasswordController::class, 'index']);
    Route::put('/reset-password', [ResetPasswordController::class, 'resetPassword']);
    Route::get('barang/label/{id}', [BarangController::class, 'cetakLabel']);

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('logout', [LoginController::class, 'logout'])
    ->name('logout');

});


Route::middleware(['auth', 'checkRole:kepalabagianumum,purchase'])->group(function(){
    Route::resource('/permintaan', StatusPengadaanController::class);
     Route::put('/permintaan/{id}/setuju', [StatusPengadaanController::class, 'setPersetujuan'])->name('permintaan.setuju');
    Route::put('/permintaan/{id}/tolak', [StatusPengadaanController::class, 'setPenolakan'])->name('permintaan.tolak');
});


Route::group(['middleware' => ['auth', 'staff']], function(){
    Route::resource('/datauser', DataUserController::class);
    Route::get('permintaan/laporan-pengadaan/{id}', [StatusPengadaanController::class, 'cetakPengadaanBarang']);
});


Route::group(['middleware' => ['auth', 'staff',]], function(){
    Route::get('/pengadaan/cetak', [PengadaanController::class, 'cetak'])->name('pengadaan.cetak');
    Route::get('/pengadaan/{id}/cetak', [PengadaanController::class, 'cetakPerPengadaan'])->name('pengadaan.cetak.per');
    Route::resource('/pengadaan', PengadaanController::class);
    
});


// Route::group(['middleware' => ['auth', 'staff']], function(){
//     Route::resource('/pengadaan', PengadaanController::class);
// });


// Route::middleware(['auth', 'checkRole:kepalabagianumum,purchase,staff'])->group(function(){
//     Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
// });



// Route::group(['middleware' => ['auth', 'purchase']], function(){
//     Route::resource('/datauser', DataUserController::class);
//     Route::get('permintaan/laporan-pengadaan/{id}', [StatusPengadaanController::class, 'cetakPengadaanBarang']);
// });



