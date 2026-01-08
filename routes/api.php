<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\ActionControllerAuthi;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Logged out']);
});



// Protected routes: to be accessed with Bearer token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (Request $request) {
        return $request->user();
    });


    Route::get('/secret', function (Request $request) {
        return response('This is a secret for authenticated users only.', 200)
            ->header('Content-Type', 'text/plain');
    });
});

Route::get('/hello', function () {
    return response()->json(['message' => 'Hello, World!']);
});


// -----Action Controller Route-----

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Public-ish (cached) action router
Route::prefix('conact')->group(function () {
    Route::any('{apiGroup}/{controllerName}/{actionName}/{callType?}', [ActionController::class, 'index'])
         ->middleware('cache'); // your custom cache middleware
});

Route::prefix('authi')->group(function () {
    Route::any('{apiGroup}/{controller}/{actionName}/{callType?}', [ActionControllerAuthi::class, 'index'])
        ->middleware(['auth:sanctum']);
});


// // Auth’d by token only (like your legacy 'authi-phone')
// Route::prefix('authi-phone')->group(function () {
//     Route::any('{apiGroup}/{controllerName}/{actionName}/{callType?}', [ActionControllerAuthi::class, 'index'])
//          ->middleware('auth:api');
// });

