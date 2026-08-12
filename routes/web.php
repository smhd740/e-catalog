<?php

use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return strtolower(auth()->user()->type) === 'admin'
        ? redirect()->route('dashboard')
        : redirect()->route('products.index');
});

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.store')->middleware('guest');
Route::get('/register', [AuthController::class, 'register'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'store'])->name('register.store')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/email/verify', function () {
    return view('Auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/products');
})->name('verification.verify');


Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'verification link sent');
})->name('verification.send');







Route::middleware(['auth'])->group(function () {

Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('isAdmin')
        ->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware(['isAdmin'])->group(function () {
        Route::resource('tags', TagController::class);
    });

    Route::prefix('brands')->middleware('isAdmin')->group(function () {
        Route::get('/', [BrandController::class, 'index'])->middleware('throttle:20,1');
        Route::view('create', 'brands.add');
        Route::post('add', [BrandController::class, 'create']);
        Route::delete('delete/{id}', [BrandController::class, 'destroy']);
        Route::get('edit/{id}', [BrandController::class, 'edit']);
        Route::post('update/{id}', [BrandController::class, 'update']);
    });

    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'index']);
        Route::view('create', 'category.add');
        Route::post('add', [CategoryController::class, 'create']);
        Route::delete('delete/{id}', [CategoryController::class, 'destroy']);
        Route::get('edit/{id}', [CategoryController::class, 'edit']);
        Route::post('update/{id}', [CategoryController::class, 'update']);
    });

    Route::prefix('products')->controller(ProductController::class)->group(function () {
        Route::get('/', 'index')->name('products.index');
        Route::get('/create', 'create')->name('products.create');
        Route::post('/', 'store')->name('products.store');
        Route::get('/{product}/edit', 'edit')->name('products.edit');
        Route::put('/{product}', 'update')->name('products.update');
        Route::delete('/{product}', 'destroy')->name('products.destroy');
        Route::get('show', 'show');
    });

});
