<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'role:client'])->group(function () {
    Route::get('/client/dashboard', [App\Http\Controllers\ClientDashboardController::class, 'index'])->name('client.dashboard');
    Route::get('/client/profile/create', [App\Http\Controllers\ClientProfileController::class, 'create'])->name('client.profile.create');
    Route::post('/client/profile', [App\Http\Controllers\ClientProfileController::class, 'store'])->name('client.profile.store');
    Route::get('/client/profile/edit', [App\Http\Controllers\ClientProfileController::class, 'edit'])->name('client.profile.edit');
    Route::patch('/client/profile', [App\Http\Controllers\ClientProfileController::class, 'update'])->name('client.profile.update');
    Route::post('/client/assign-accountant', [App\Http\Controllers\ClientDashboardController::class, 'assignAccountant'])->name('client.assign.accountant');
    Route::post('/client/bill', [App\Http\Controllers\BillController::class, 'store'])->name('client.bill.store');
    Route::get('/client/journal/{id}/pdf', [App\Http\Controllers\PdfController::class, 'download'])->name('client.pdf.download');
});

Route::middleware(['auth', 'verified', 'role:accountant'])->group(function () {
    Route::get('/accountant/dashboard', [App\Http\Controllers\AccountantDashboardController::class, 'index'])->name('accountant.dashboard');
    Route::post('/accountant/bill/{id}/ocr', [App\Http\Controllers\JournalEntryController::class, 'store'])->name('accountant.bill.ocr');
    Route::get('/accountant/journal/{id}/edit', [App\Http\Controllers\JournalEntryController::class, 'edit'])->name('accountant.journal.edit');
    Route::put('/accountant/journal/{id}', [App\Http\Controllers\JournalEntryController::class, 'update'])->name('accountant.journal.update');
    Route::delete('/accountant/journal/{id}', [App\Http\Controllers\JournalEntryController::class, 'destroy'])->name('accountant.journal.destroy');
    Route::get('/accountant/journal/{id}/pdf', [App\Http\Controllers\PdfController::class, 'download'])->name('accountant.pdf.download');
    Route::get('/accountant/profile/create', [App\Http\Controllers\AccountantProfileController::class, 'create'])->name('accountant.profile.create');
    Route::post('/accountant/profile', [App\Http\Controllers\AccountantProfileController::class, 'store'])->name('accountant.profile.store');
    Route::get('/accountant/profile/edit', [App\Http\Controllers\AccountantProfileController::class, 'edit'])->name('accountant.profile.edit');
    Route::patch('/accountant/profile', [App\Http\Controllers\AccountantProfileController::class, 'update'])->name('accountant.profile.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
