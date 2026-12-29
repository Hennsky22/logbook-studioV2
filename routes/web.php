
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ChecklistPemeriksaanController;
use App\Http\Controllers\MonitoringPublikController;
use App\Http\Controllers\StudioCrewController;

/*
|--------------------------------------------------------------------------
| Fungsi Pengalihan Berdasarkan Role
|--------------------------------------------------------------------------
*/

$redirectByRole = function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    return Auth::user()->role === 'kepala_studio'
        ? redirect('/dashboard')
        : redirect('/logbooks');
};

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () use ($redirectByRole) {
    return $redirectByRole();
});

/*
|--------------------------------------------------------------------------
| Login dan Logout
|--------------------------------------------------------------------------
*/

// Halaman login
Route::get('/login', function () use ($redirectByRole) {
    if (Auth::check()) {
        return $redirectByRole();
    }

    return app(AuthController::class)->showLogin();
})->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin dan Kepala Studio
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,kepala_studio'])->group(function () {

    // Logbook dan laporan
    Route::get('/logbooks', [LogbookController::class, 'index'])
        ->name('logbooks.index');

    Route::get('/reports', [LogbookController::class, 'reports'])
        ->name('reports.index');

    // Inventaris
    Route::get('/barang', [ManagementController::class, 'items'])
        ->name('items.index');

    Route::get('/barang/{item}/foto', [ManagementController::class, 'showItemPhoto'])
        ->name('items.photo');

    // Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('loans.index');

    // Pemeliharaan
    Route::get('/pemeliharaan', [PemeliharaanController::class, 'index'])
        ->name('maintenance.index');
});

/*
|--------------------------------------------------------------------------
| Detail Data
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,kepala_studio'])->group(function () {

    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
        ->name('loans.show');

    Route::get('/pemeliharaan/{pemeliharaan}', [PemeliharaanController::class, 'show'])
        ->name('maintenance.show');
});

/*
|--------------------------------------------------------------------------
| Operasional Logbook, Peminjaman, dan Pemeliharaan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,kepala_studio'])->group(function () {

    // Logbook
    Route::get('/logbooks/create', [LogbookController::class, 'create'])
        ->name('logbooks.create');

    Route::post('/logbooks', [LogbookController::class, 'store'])
        ->name('logbooks.store');

    // Peminjaman
    Route::get('/peminjaman/tambah', [PeminjamanController::class, 'create'])
        ->name('loans.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('loans.store');

    Route::post('/peminjaman/{peminjaman}/pengembalian', [PeminjamanController::class, 'returnItem'])
        ->name('loans.return');

    // Pemeliharaan
    Route::get('/pemeliharaan/tambah', [PemeliharaanController::class, 'create'])
        ->name('maintenance.create');

    Route::post('/pemeliharaan', [PemeliharaanController::class, 'store'])
        ->name('maintenance.store');
});

/*
|--------------------------------------------------------------------------
| Khusus Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Inventaris
    Route::get('/barang/tambah', [ManagementController::class, 'createItem'])
        ->name('items.create');

    Route::post('/barang', [ManagementController::class, 'storeItem'])
        ->name('items.store');

    Route::get('/barang/{item}/edit', [ManagementController::class, 'editItem'])
        ->name('items.edit');

    Route::put('/barang/{item}', [ManagementController::class, 'updateItem'])
        ->name('items.update');

    Route::delete('/barang/{item}', [ManagementController::class, 'destroyItem'])
        ->name('items.destroy');

    // Penghapusan peminjaman
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
        ->name('loans.destroy');

    // Penghapusan pemeliharaan
    Route::delete('/pemeliharaan/{pemeliharaan}', [PemeliharaanController::class, 'destroy'])
        ->name('maintenance.destroy');

    // Edit pemeliharaan
    Route::get('/pemeliharaan/{pemeliharaan}/edit', [PemeliharaanController::class, 'edit'])
        ->name('maintenance.edit');

    Route::put('/pemeliharaan/{pemeliharaan}', [PemeliharaanController::class, 'update'])
        ->name('maintenance.update');
});

/*
|--------------------------------------------------------------------------
| Manajemen User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('manajemen-user')
    ->name('management.users.')
    ->group(function () {

        Route::get('/', [UserManagementController::class, 'index'])
            ->name('index');

        Route::get('/tambah', [UserManagementController::class, 'create'])
            ->name('create');

        Route::post('/', [UserManagementController::class, 'store'])
            ->name('store');

        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('edit');

        Route::put('/{user}', [UserManagementController::class, 'update'])
            ->name('update');

        Route::delete('/{user}', [UserManagementController::class, 'destroy'])
            ->name('destroy');
    });

/*
|--------------------------------------------------------------------------
| Manajemen Crew
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('manajemen-crew')
    ->name('management.crews.')
    ->controller(StudioCrewController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/', 'store')->name('store');

        Route::put('/{crew}', 'update')->name('update');

        Route::delete('/{crew}', 'destroy')->name('destroy');
    });

/*
|--------------------------------------------------------------------------
| Dashboard Kepala Studio
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    if (Auth::user()->role !== 'kepala_studio') {
        return redirect('/logbooks');
    }

    return app(UserDashboardController::class)->index(
        request()
    );
})->middleware('auth')->name('dashboard.user');

// Inventaris kepala studio
Route::get('/dashboard/inventaris', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    if (Auth::user()->role !== 'kepala_studio') {
        return redirect('/logbooks');
    }

    return app(UserDashboardController::class)->inventory(
        request()
    );
})->middleware('auth')->name('dashboard.inventory');

/*
|--------------------------------------------------------------------------
| Checklist dan History Kepala Studio
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:kepala_studio'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {

        // Monitoring laporan harian
        Route::get('/monitoring', [
            UserDashboardController::class,
            'monitoring'
        ])->name('monitoring');

        // Halaman checklist
        Route::get('/checklist', [
            ChecklistPemeriksaanController::class,
            'index'
        ])->name('checklist');

        // Tambah peralatan checklist
        Route::post('/checklist/items', [
            ChecklistPemeriksaanController::class,
            'storeChecklistItem'
        ])->name('checklist.items.store');

        // Edit nama peralatan checklist
        Route::put('/checklist/items/{item}', [
            ChecklistPemeriksaanController::class,
            'updateChecklistItem'
        ])->whereNumber('item')
          ->name('checklist.items.update');

        // Simpan seluruh pemeriksaan
        Route::post('/checklist/simpan-semua', [
            ChecklistPemeriksaanController::class,
            'storeAll'
        ])->name('checklist.all');

        // Simpan pemeriksaan satu per satu
        Route::post('/checklist', [
            ChecklistPemeriksaanController::class,
            'store'
        ])->name('checklist.store');

        // Simpan personel
        Route::post('/checklist/crew', [
            ChecklistPemeriksaanController::class,
            'storeCrew'
        ])->name('checklist.crew');

        // Tambah unit kerja dari halaman checklist
        Route::post('/checklist/unit-kerja', [
            ChecklistPemeriksaanController::class,
            'storeCrewUnit'
        ])->name('checklist.crew-units.store');

        // Edit nama unit kerja per studio
        Route::put('/checklist/unit-kerja/{id}', [
            ChecklistPemeriksaanController::class,
            'updateCrewUnit'
        ])->whereNumber('id')->name('checklist.crew-units.update');

        // Crew pengganti
        Route::post('/checklist/crew-pengganti', [
            ChecklistPemeriksaanController::class,
            'storeCrewPengganti'
        ])->name('checklist.replacements.store');

        Route::put('/checklist/crew-pengganti/{id}', [
            ChecklistPemeriksaanController::class,
            'updateCrewPengganti'
        ])->whereNumber('id')->name('checklist.replacements.update');

        // Simpan keterangan
        Route::post('/checklist/keterangan', [
            ChecklistPemeriksaanController::class,
            'storeKeterangan'
        ])->name('checklist.keterangan');

        // Riwayat pemeriksaan
        Route::get('/history', [
            ChecklistPemeriksaanController::class,
            'history'
        ])->name('history');
    });

/*
|--------------------------------------------------------------------------
| Alias Riwayat
|--------------------------------------------------------------------------
*/

Route::get('/riwayat', [
    ChecklistPemeriksaanController::class,
    'history'
])
    ->middleware(['auth', 'role:kepala_studio'])
    ->name('history');

/*
|--------------------------------------------------------------------------
| Monitoring Publik Tanpa Login
|--------------------------------------------------------------------------
*/

// Halaman utama monitoring publik
Route::get('/monitoring', [
    MonitoringPublikController::class,
    'index'
])->name('monitoring.public');

// Data monitoring
Route::get('/monitoring/data', [
    MonitoringPublikController::class,
    'data'
])->name('monitoring.public.data');

// Data detail studio
Route::get('/monitoring/{studio}/data', [
    MonitoringPublikController::class,
    'detailData'
])
    ->whereIn('studio', [
        'master-control-room',
        'berita',
        'penyiaran'
    ])
    ->name('monitoring.public.detail.data');

// Halaman detail studio
Route::get('/monitoring/{studio}', [
    MonitoringPublikController::class,
    'detail'
])
    ->whereIn('studio', [
        'master-control-room',
        'berita',
        'penyiaran'
    ])
    ->name('monitoring.public.detail');
