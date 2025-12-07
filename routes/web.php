<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

// les controllers
use App\Http\Controllers\homeController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\LivresController;
use App\Http\Controllers\AdminController;



Route::get('/', [homeController::class, 'index'])->name('home');

Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

// pour les profiles
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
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

Route::middleware(['auth'])->group(function () {
    // pour les categories
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');

    // pour les livres
    Route::get('/livres', [LivresController::class, 'index'])->name('livres.index');
});