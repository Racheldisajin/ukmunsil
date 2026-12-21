<?php

use App\Http\Controllers\Api\SikApiController;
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
