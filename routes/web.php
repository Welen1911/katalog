<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', \App\Livewire\Shop\ProductCatalog::class)->name('home');
Route::get('/product/{product:slug}', \App\Livewire\Shop\ProductDetails::class)->name('product.details');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rotas administrativas
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::post('/upload', [App\Http\Controllers\UploadController::class, 'store'])->name('upload.store');
    Route::get('/categories', \App\Livewire\Admin\Categories\ListCategories::class)->name('admin.categories.index');
    Route::get('/categories/create', \App\Livewire\Admin\Categories\CreateCategory::class)->name('admin.categories.create');
    Route::get('/categories/{category}/edit', \App\Livewire\Admin\Categories\EditCategory::class)->name('admin.categories.edit');

    Route::get('/products', \App\Livewire\Admin\Products\ListProducts::class)->name('admin.products.index');
    Route::get('/products/create', \App\Livewire\Admin\Products\CreateProduct::class)->name('admin.products.create');
    Route::get('/products/{product}/edit', \App\Livewire\Admin\Products\EditProduct::class)->name('admin.products.edit');
});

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
