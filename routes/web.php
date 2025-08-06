<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoatController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('hello', [BoatController::class, "hello"]);
Route::get('hello/{name}', [BoatController::class, "boatName"]);


//Post
Route::post('sendData', [BoatController::class, "sendBoat"]);


