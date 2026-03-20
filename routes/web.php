<?php

use App\Http\Controllers\Admin\GuestController as AdminGuestController;
use App\Http\Controllers\ComposeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Surat_MasukController;
use App\Http\Controllers\Surat_KeluarController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/', [HomeController::class, 'home']);

// Dashboard Guest

Route::group(['middleware' => ['auth', 'role:guest'], 'as' => 'guest.', 'prefix' => 'guest'], function () {
    Route::get('dashboard', [GuestController::class, 'index'])->name('index');
    Route::get('surat/create', [GuestController::class, 'create'])->name('surat.create');
    Route::post('surat', [GuestController::class, 'store'])->name('surat.store');
    Route::get('surat/{surat_masuk}', [GuestController::class, 'show'])->name('surat.show');
    Route::get('surat-keluar/surat-keluar', [GuestController::class, 'surat'])->name('surat.keluar.index');
});

Route::group(['middleware' => ['auth', 'role:admin'], 'prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    Route::get('/data-admin', [DashboardController::class, 'dataadmin'])->name('data-admin.index');
    Route::put('/data-admin', [DashboardController::class, 'dataadmin_update'])->name('data-admin.update');

    Route::group(['prefix' => 'guest', 'as' => 'guest.'], function () {
        Route::get('/', [AdminGuestController::class, 'index'])->name('index');
        Route::get('/{user}', [AdminGuestController::class, 'show'])->name('show');
    });

    Route::get('/admin-user', [DashboardController::class, 'adminuser'])->name('admin.user');

    //Create Surat

    Route::get('/buat-surat/paragraf', [ComposeController::class, 'paragraf'])->name('compose.paragraf');
    Route::post('/buat-surat/create_paragraf', [ComposeController::class, 'create_paragraf'])->name('compose.paragraf.create');

    // Surat Masuk

    Route::get('/surat-masuk', [Surat_MasukController::class, 'index'])->name('surat_masuk.index');
    Route::get('/surat-masuk/tambah-data', [Surat_MasukController::class, 'create'])->name('surat_masuk.create');
    Route::post('/surat-masuk/tambah-data', [Surat_MasukController::class, 'store'])->name('surat_masuk.store');
    Route::get('/surat-masuk/{surat_masuk}', [Surat_MasukController::class, 'show'])->name('surat_masuk.show');
    Route::get('/inbox', [Surat_MasukController::class, 'inbox'])->name('surat.suratmasuk');
    Route::post('/inbox/approve', [Surat_MasukController::class, 'bulk_approve'])->name('surat.suratmasuk.bulk_approve');
    Route::get('/inbox/approve/{surat_masuk}', [Surat_MasukController::class, 'approve'])->name('surat.suratmasuk.approve');
    // Route::get('/inbox/delete', [Surat_MasukController::class, 'delete'])->name('surat.suratmasuk.delete');

    // Surat Keluar

    Route::get('/surat-keluar', [Surat_KeluarController::class, 'index'])->name('surat_keluar.index');
    Route::get('/surat-keluar/create', [Surat_KeluarController::class, 'create'])->name('surat_keluar.create');
    Route::post('/surat-keluar/tambah-data', [Surat_KeluarController::class, 'store'])->name('surat_keluar.store');
    Route::get('/surat-keluar/{surat_keluar}/edit', [Surat_KeluarController::class, 'edit'])->name('surat_keluar.edit');
    Route::put('/surat-keluar/{surat_keluar}', [Surat_KeluarController::class, 'update'])->name('surat_keluar.update');
    Route::get('/surat-keluar/{surat_keluar}', [Surat_KeluarController::class, 'show'])->name('surat_keluar.show');
});

require __DIR__ . '/auth.php';