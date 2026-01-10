<?php

use App\Http\Controllers\ActionControllers\JobActionControllerAuthi;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/xdebug-test', function () {
    $a = 10;
    $b = 20;
    $c = $a + $b; // breakpoint here
    return "Xdebug working";
});


Route::get('/__test', function () {
    dd(
        NotificationService::class,
        class_exists(NotificationService::class)
    );
});

Route::get('/dev/job/{jobId}/ready', function ($jobId) {

    // Fake a Request object (same pattern as your action controller)
    $request = Request::create(
        '/dev/job/ready',
        'POST',
        ['jobId' => $jobId]
    );

    // Manually bind auth (must be logged in)
    auth()->loginUsingId(1); // 👈 TEMP: customer/admin user

    $controller = new JobActionControllerAuthi($request);

    return $controller->readyJob();

})->middleware('auth');
