<?php

use App\Http\Controllers\Api\SikApiController;
use App\Http\Controllers\Api\VirtualAccountCallbackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

Route::prefix('sik')->group(function () {
    Route::post('/docx', [SikApiController::class, 'generateDocx'])->name('api.sik.docx');
});

Route::post('/virtual-accounts/callback', VirtualAccountCallbackController::class)
    ->name('api.virtual-accounts.callback');
