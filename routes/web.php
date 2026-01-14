<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PlanController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [MemberController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Member routes - CRUD operations
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

    Route::get('/members/trash', [MemberController::class, 'trash'])->name('members.trash');
    Route::post('/members/{id}/restore', [MemberController::class, 'restore'])->name('members.restore');
    Route::delete('/members/{id}/force-delete', [MemberController::class, 'forceDelete'])->name('members.force-delete');
    
    // Export
    Route::get('/members/export', [MemberController::class, 'export'])->name('members.export');
});

// Plan routes - CRUD operations
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
    Route::post('/plans', [PlanController::class, 'store'])->name('plans.store');
    Route::put('/plans/{plan}', [PlanController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->name('plans.destroy');
});

// Settings routes
Route::middleware(['auth', 'verified'])->prefix('settings')->name('settings.')->group(function () {
    Route::get('/profile', function () {
        return view('settings.profile');
    })->name('profile');
    
    Route::get('/password', function () {
        return view('settings.password');
    })->name('password');
    
    Route::get('/appearance', function () {
        return view('settings.appearance');
    })->name('appearance');
});
