<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\AlatController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PeminjamanController;

use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Auth;

use App\Models\Alat;
use App\Models\User;
use App\Models\Peminjaman;


// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return Inertia::render('Dashboard/Admin', [
            'user' => $user,
            'stats' => [
                'total_alat' => Alat::count(),
                'total_mahasiswa' => User::where('role', 'mahasiswa')->count(),
                'peminjaman_aktif' => Peminjaman::where('status', 'disetujui')->count(),
                'peminjaman_selesai' => Peminjaman::where('status', 'selesai')->count(),
            ]
        ]);
    } elseif ($user->role === 'mahasiswa') {
        $alat = Alat::query()
            ->when(request('search'), function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%");
            })
            ->paginate(12);

        return Inertia::render('Dashboard/Mahasiswa', [
            'user' => $user,
            'alat' => $alat,
            'filters' => request()->only('search'),
        ]);
    }

    Auth::logout();
    return redirect('/login')->withErrors(['message' => 'Role tidak dikenali']);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/mahasiswa/alat', function (\Illuminate\Http\Request $request) {
        $query = \App\Models\Alat::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%$search%")
                ->orWhere('jenis', 'like', "%$search%");
        }

        return Inertia::render('Alat/List', [
            'alat' => $query->paginate(10),
            'filters' => $request->only('search'),
        ]);
    })->middleware(['auth'])->name('mahasiswa.alat');
    Route::get('/mahasiswa/peminjaman/create', [PeminjamanController::class, 'create'])
        ->middleware('auth')->name('mahasiswa.peminjaman.create');

    Route::get('/mahasiswa/peminjaman/{alat_id}/create', [PeminjamanController::class, 'create'])
        ->middleware('auth')->name('mahasiswa.peminjaman.create_with_alat');

    Route::post('/mahasiswa/peminjaman', [PeminjamanController::class, 'store'])
        ->middleware('auth')->name('mahasiswa.peminjaman.store');

    Route::get('/mahasiswa/peminjaman', [PeminjamanController::class, 'riwayat'])
        ->middleware('auth')->name('mahasiswa.peminjaman.riwayat');

    Route::resource('alat', AlatController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::get('/export-peminjaman/pdf', [ExportController::class, 'exportPDF'])->name('peminjaman.export.pdf');
    Route::post('/peminjaman/{id}/verifikasi', [PeminjamanController::class, 'verifikasi'])->name('peminjaman.verifikasi'); // admin

});

require __DIR__ . '/auth.php';