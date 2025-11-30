<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;


use App\Http\Controllers\SubcellController;
use App\Http\Controllers\WalkController;
use App\Http\Controllers\OutputController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Public planner page
Route::get('/planner', [OutputController::class, 'index'])->name('planner.index');
Route::get('/planner/grid', [OutputController::class, 'grid'])->name('planner');
Route::get('/planner/export', [OutputController::class, 'exportGrid'])->name('planner.exportGrid');
Route::get('/planner/index/export', [OutputController::class, 'exportIndex'])->name('planner.export');

// Coordinator areas (also allows admins who may have coord role)
Route::middleware(['auth', 'coord'])->group(function () {
    Route::resource('subcells', SubcellController::class)->except('show');
    Route::resource('walks', WalkController::class)->except(['show', 'index']);
    Route::post('/walks/{walk}/status', [WalkController::class, 'updateStatus'])
        ->name('walks.updateStatus');
});

// Both coordinators and leads can view walks index
Route::middleware(['auth'])->group(function () {
    Route::get('/walks', [WalkController::class, 'index'])->name('walks.index');
});

// Admin routes for page management
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('admin/pages', PageController::class)->names([
        'index' => 'admin.pages.index',
        'create' => 'admin.pages.create',
        'store' => 'admin.pages.store',
        'edit' => 'admin.pages.edit',
        'update' => 'admin.pages.update',
        'destroy' => 'admin.pages.destroy',
    ]);
});

// Admin routes for user management
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('admin/users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);
});

// Lead-only routes for walk management
Route::middleware(['auth', 'lead'])->group(function () {
    Route::get('/walks/lead/create', [WalkController::class, 'createForLead'])
        ->name('walks.createForLead');
    Route::post('/walks/lead', [WalkController::class, 'storeForLead'])
        ->name('walks.storeForLead');
    Route::get('/walks/{walk}/lead/edit', [WalkController::class, 'editForLead'])
        ->name('walks.editForLead');
    Route::patch('/walks/{walk}/lead', [WalkController::class, 'updateForLead'])
        ->name('walks.updateForLead');
});

use App\Http\Controllers\Auth\GoogleController;

// Google OAuth routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/callback/google', [GoogleController::class, 'handleGoogleCallback']);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
