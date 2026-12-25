<?php
use App\Http\Controllers\BerandaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/about', [BerandaController::class, 'about'])->name('about');
Route::get('/klasemen', [BerandaController::class, 'klasemen'])->name('klasemen');
Route::get('/schedule/{cabang}', [BerandaController::class, 'schedule'])->name('schedule.cabang');
Route::post('/comment', [BerandaController::class, 'storeComment'])->name('store.comment');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
