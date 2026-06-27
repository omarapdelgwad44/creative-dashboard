<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard\Index;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function () {

    // Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('/', Login::class)->name('login');
        Route::get('/register', Register::class)->name('register');
    });

    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    // Dashboard Routes
    Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', Index::class)->name('index');
        Route::get('/faqs', \App\Livewire\Dashboard\Admin\Faqs\FaqsManagement::class)->name('faqs.index')->middleware('permission:view_faqs');
        Route::get('/roles', App\Livewire\Dashboard\Admin\Roles\RolesManagement::class)->name('roles.index')->middleware('permission:view_roles');
        Route::get('/users', \App\Livewire\Dashboard\Admin\Users\UsersManagement::class)->name('users.index')->middleware('permission:view_users');
        
        // E-Commerce
        Route::get('/brands', \App\Livewire\Dashboard\Admin\Brands\BrandsManagement::class)->name('brands.index')->middleware('permission:view_brands');
        Route::get('/products', \App\Livewire\Dashboard\Admin\Products\ProductsManagement::class)->name('products.index')->middleware('permission:view_products');

        Route::get('/profile', App\Livewire\Dashboard\Profile\UserProfile::class)->name('profile');
        Route::get('/settings', App\Livewire\Dashboard\Admin\Settings\GeneralSettingsManager::class)->name('settings.index')->middleware('permission:view_settings');
    });

});
