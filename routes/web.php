<?php

use App\Http\Controllers\Api;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    // Same-origin JSON endpoints for the workspace: session authentication and CSRF apply.
    Route::prefix('api')->group(function () {
        Route::put('layout', Api\LayoutController::class);
        Route::get('activities', [Api\ActivityController::class, 'index']);
        Route::post('activities', [Api\ActivityController::class, 'store']);

        $resources = [
            'users' => Api\UserController::class,
            'clients' => Api\ClientController::class,
            'contacts' => Api\ContactController::class,
            'events' => Api\EventController::class,
        ];

        foreach ($resources as $name => $controller) {
            Route::get($name, [$controller, 'index']);
            Route::post($name, [$controller, 'store']);
            Route::patch($name, [$controller, 'bulkUpdate']);
            Route::delete($name, [$controller, 'destroy']);
            Route::patch("{$name}/{id}", [$controller, 'update'])->whereNumber('id');
        }
    });
});
