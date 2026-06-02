<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LockCrudController;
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
    return redirect('admin/login');
});


Route::get('/lockform', function () {
    return view('raslockform');
});

Route::get("show-lock",[LockCrudController::class,"showlock"])->name('showlock');

Route::get("lock-fetch",[LockCrudController::class,"lockfetch"])->name('lockfetch');

Route::post("savetransaction",[LockCrudController::class,"savetransaction"])->name('savetransaction');

Route::post("sentemail",[LockCrudController::class,"sentemail"])->name('sent.email');

Route::post("sentemails",[LockCrudController::class,"sentemails"])->name('sent.emails');