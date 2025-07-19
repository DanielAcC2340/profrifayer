<?php

use App\Http\Controllers\indexController;
use Illuminate\Support\Facades\Route;
use App\http\Controllers\productoscontroller;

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

//Route::get('/', function () {
//    return view('indexController');
//});
Route::get('/', indexController::class);

Route::controller(productoController::class)->group(function(){
    Route::get('/productos',"index");
    Route::get('productos/crear',"create");
    Route::get('productos/{product}',"show");
});


