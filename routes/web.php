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
use App\Http\Controllers\UserDashController;



Route::get('/', [homeController::class, 'index'])->name('home');

Route::prefix('/dashboard')->group(function(){
    // Route principale du Dashboard
    Route::get('', [UserDashController::class, 'index'])->name('dashboard');
    // Routes AJAX pour les listes
    Route::get('/favorites', [UserDashController::class, 'getFavorites'])->name('dashboard.favorites');
    Route::get('/save-books', [UserDashController::class, 'getSaveBooks'])->name('dashboard.save-books');

})->middleware(['auth'])->name('dashboard');

// pour un admin
Route::middleware(['auth'])->prefix('/AdminDashboard')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('AdminDashboard');
    // la gestion des livres
    Route::get('/CreateLivres', [LivresController::class, 'create'])->name('livres.create');
    Route::post('/CreateLivres', [LivresController::class, 'store'])->name('livres.store');
    Route::get('/edit/{livre_id}', [LivresController::class, 'edit'])->name('livres.edit');
    Route::post('/edit/{livre_id}', [LivresController::class, 'store'])->name('livres.store');
    Route::post('/delete/{livre_id}', [LivresController::class,'delete'])->name('livres.delete');
});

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
    Route::prefix('/categories')->group(function () {
        Route::get('/', [CategoriesController::class, 'index'])->name('categories.index');
        // Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
        // Route::post('/categories/store', [CategoriesController::class, 'store'])->name('categories.store');
    });

    // pour les livres
    Route::prefix('/livres')->group(function(){
        Route::get('/', [LivresController::class, 'index'])->name('livres.index');
        Route::post('/{livre}/favorite', [LivresController::class, 'toggleFavorite'])->name('livres.toggle_favorite');
        Route::post('/{livre}/save-books', [LivresController::class, 'toggleSaveBook'])->name('livres.toggle_save_book');
        // Route pour afficher la vue de lecture (le conteneur)
        Route::get('/{livre}/read', [LivresController::class, 'read'])->name('livres.read');
        // Route pour servir le fichier PDF réel
        Route::get('/{livre}/file', [LivresController::class, 'showPdfFile'])->name('livres.pdf');
        
    });
});