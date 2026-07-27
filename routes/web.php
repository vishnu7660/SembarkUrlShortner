<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
// Route::get('/dashboard', function () {
//     $user = auth()->user();
//     return view('dashboard', compact('user'));
// })->middleware('auth')->name('dashboard');


Route::middleware('auth')->group(function () {
    ////// DashboardController //////
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    /////Profile Controller ///////
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // InvitationController ////
    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
    Route::get('/invitations/accept/{token}', [InvitationController::class, 'accept'])
        ->name('invitations.accept');
    Route::post('/invitations/accept/{token}', [InvitationController::class, 'complete'])
        ->name('invitations.complete');

    ///// Short url routes ///////
    Route::get('/shortUrls/create', [ShortUrlController::class, 'create'])
        ->name('shortUrls.create');
    Route::post('/shortUrls', [ShortUrlController::class, 'store'])
        ->name('shortUrls.store');
    // Route::get('/{shortCode}', [ShortUrlController::class, 'redirect'])
    //     ->name('shortUrls.redirect');
    Route::get('/s/{shortCode}', [ShortUrlController::class, 'redirect'])
    ->name('shortUrls.redirect');
});


// Route::get('/admin-only', function () {
//     return 'Welcome Admin';
// })->middleware(['auth', 'role:Admin']);
// Route::get('/admin-only', [AdminController::class, 'index'])
//     ->middleware(['auth', 'role:Admin']);

require __DIR__ . '/auth.php';
