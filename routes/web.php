<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'welcome'])->name('welcome');
Route::post('/track-request', [PublicController::class, 'trackRequest'])->name('track.request');

Route::get('/dashboard', function () {
    if (userIsAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('resident.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('resident')->name('resident.')->group(function () {
    Route::get('/dashboard', [ResidentController::class, 'dashboard'])->name('dashboard');
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{request}', [RequestController::class, 'show'])->name('requests.show');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/requests', [AdminController::class, 'requests'])->name('requests.index');
    Route::get('/requests/{request}', [AdminController::class, 'showRequest'])->name('requests.show');
    Route::get('/requests/{request}/edit', [AdminController::class, 'editRequest'])->name('requests.edit');
    Route::patch('/requests/{request}', [AdminController::class, 'updateRequest'])->name('requests.update');
    Route::delete('/requests/{request}', [AdminController::class, 'destroyRequest'])->name('requests.destroy');
    Route::patch('/requests/{request}/status', [AdminController::class, 'updateStatus'])->name('requests.update-status');
    Route::post('/requests/{request}/pay', [AdminController::class, 'acceptPayment'])->name('requests.accept-payment');
    Route::get('/requests/{request}/pdf', [AdminController::class, 'generatePdf'])->name('requests.pdf');
    Route::get('/residents', [AdminController::class, 'residents'])->name('residents');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::patch('/settings/document-types/{documentType}/fee', [AdminController::class, 'updateDocumentFee'])->name('document-types.fee');
    Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::get('/announcements/{announcement}', [AdminController::class, 'showAnnouncement'])->name('announcements.show');
    Route::patch('/announcements/{announcement}', [AdminController::class, 'updateAnnouncement'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');
});

require __DIR__.'/auth.php';
