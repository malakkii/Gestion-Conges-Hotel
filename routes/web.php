<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClientsController;
use App\Http\Controllers\FacturesController;
use App\Http\Controllers\HotelsController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\hoteelController;
use App\Http\Controllers\todoController;
use App\Http\Controllers\detailsController;
use App\Http\Controllers\contactController;

use Illuminate\Support\Facades\Auth;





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

Route::prefix('admin')->middleware('auth','isAdmin')->group(function () {
    Route::get('/home', function () {
        return view('home');
    })->name('home');
    Route::get('/clients', [App\Http\Controllers\ClientsController::class,'index'])->name('clients');
    Route::get('/clients/update/{client_number}', [App\Http\Controllers\ClientsController::class,'update'])->name('clients.update');
    Route::get('/clients/index', [App\Http\Controllers\ClientsController::class,'index'])->name('clients.index');
    Route::get('/clients/edit/{client_number}', [App\Http\Controllers\ClientsController::class,'edit'])->name('clients.edit');
    Route::get('/clients/show/{client_number}', [App\Http\Controllers\ClientsController::class,'show'])->name('clients.show');
    Route::get('/clients/store', [App\Http\Controllers\ClientsController::class,'store'])->name('clients.store');
    //Route::post('/clients/store', 'clientsController@store');
    Route::get('/clients/destroy/{client_number}', [App\Http\Controllers\ClientsController::class,'destroy'])->name('clients.destroy');
   
    Route::get('/Factures', [App\Http\Controllers\FacturesController::class, 'index'])->name('Factures');
    Route::get('/Factures/update/{bill_number}', [App\Http\Controllers\FacturesController::class,'update'])->name('Factures.update');
    Route::get('/Factures/index', [App\Http\Controllers\FacturesController::class,'index'])->name('Factures.index');
    Route::get('/Factures/edit/{bill_number}', [App\Http\Controllers\FacturesController::class,'edit'])->name('Factures.edit');
    Route::get('/Factures/show/{bill_number}', [App\Http\Controllers\FacturesController::class,'show'])->name('Factures.show');
    Route::get('/Factures/destroy/{bill_number}', [App\Http\Controllers\FacturesController::class,'destroy'])->name('Factures.destroy');
    Route::get('/Factures/store', [App\Http\Controllers\FacturesController::class,'store'])->name('Factures.store');
    Route::get('/Factures/create',function(){
        return view('/Factures/create');
    });
    Route::get('/clients/create',function(){
        return view('/clients/create');
    });
    Route::get('/Hotels', [App\Http\Controllers\HotelsController::class, 'index'])->name('Hotels');
    Route::get('/Reservation', [App\Http\Controllers\ReservationController::class, 'index'])->name('Reservation'); 
    Route::get('/Reservation/store/{numagent}', [App\Http\Controllers\ReservationController::class, 'store'])->name('Reservation.store'); 
   //Route::get('/Reservation/index', [App\Http\Controllers\ReservationController::class, 'index'])->name('Reservation.index'); 
    Route::get('/Reservation/index/{numagent}', [App\Http\Controllers\ReservationController::class, 'index'])->name('Reservation.index'); 
    Route::get('/Reservation/update/{numagent}', [App\Http\Controllers\ReservationController::class, 'update'])->name('Reservation.update'); 
    Route::get('/Reservation/show/{numagent}', [App\Http\Controllers\ReservationController::class,'show'])->name('Reservation.show');
    Route::get('/Reservation/edit/{numagent}', [App\Http\Controllers\ReservationController::class,'edit'])->name('Reservation.edit');
    Route::get('/Reservation/destroy/{numagent}', [App\Http\Controllers\ReservationController::class,'destroy'])->name('Reservation.destroy');
    Route::get('/Reserver/store', [App\Http\Controllers\ReserverController::class,'store'])->name('Reserver.store');
    //Route::get('/Hotels/details',  [App\Http\Controllers\HotelsController::class,'details'])->name('Hotels.details');
    Route::get('/Reservations', 'ReservationController@store')->name('Reservation.store');
    Route::get('/todo', [App\Http\Controllers\todoController::class, 'index'])->name('todo');
Route::put('/todo/store', [App\Http\Controllers\todoController::class, 'store'])->name('todo.store');
Route::get('/todo/create', function () {
    return view('todo.create');
});

    Route::get('/home',function(){
        return view('home');
    });
    Route::get('Reservation/reserver',function(){
        return view('Reservation.reserver');
    });
    Route::get('Reservation/show',function(){
        return view('Reservation.show');
    });
    
    //Route::get('/Reserver/store', [App\Http\Controllers\ReserverController::class,'store'])->name('Reserver.store');
    //Route::get('/Reservation/store', [App\Http\Controllers\ReservationController::class,'store'])->name('Reservation.store');
    //Route::get('/Reservation/index', [App\Http\Controllers\ReservationController::class,'index'])->name('Reservation.index');
    //Route::get('/Reservation/show', [App\Http\Controllers\ReservationController::class,'show'])->name('Reservation.show');


    });
    
//;

Route::get('Reservation/reserver',function(){
    return view('Reservation.reserver');
});
Route::get('/Reservation/store', [App\Http\Controllers\ReservationController::class,'store'])->name('Reservation.store');
Route::get('/Reservation/index', [App\Http\Controllers\ReservationController::class,'index'])->name('Reservation.index');
Route::get('/Reservation/show', [App\Http\Controllers\ReservationController::class,'show'])->name('Reservation.show');

Route::get('/hoteel', [App\Http\Controllers\hoteelController::class, 'index'])->name('hoteel');

//Route::get('/hoteel/index', function () {
  //  return view('hoteel.index');
//});
Route::get('/hoteel', [App\Http\Controllers\hoteelController::class, 'index'])->name('hoteel');
//Route::get('/Hotels', [App\Http\Controllers\HotelsController::class, 'index'])->name('Hotels.index');
Route::get('/contact/contacter', [App\Http\Controllers\contactController::class, 'index'])->name('contact');
Route::get('/contact/store', [App\Http\Controllers\contactController::class, 'store'])->name('contact.store');
Route::get('/Reservation', [App\Http\Controllers\ReservationController::class,'index'])->name('Reservation');

Route::get('/contact/contacter',function(){
    return view('contact/contacter');
});
Route::get('Reservation/show',function(){
    return view('Reservation.show');
});
//Route::get('/hoteel/connecter',function(){
   // return view('hoteel.connecter');
//});

//Route::get('/hoteel', [App\Http\Controllers\hoteelController::class, 'connecter'])->name('hoteel.connecter');

//Route::resource('clients', ClientsController::class);
//Route::resource('Factures',FacturesController::class);
//Route::resource('Hotels',HotelsController::class);
Route::prefix('user')->middleware('auth','isUser')->group(function () {
    Route::get('/home2', function () {
        return view('home2');
    })->name('home2');

});
//Auth::routes();

//Normal Users Routes List
//Route::middleware(['auth', 'user-access:user'])->group(function () {

//Route::get('/home2', [HomeController::class, 'index'])->name('home2');
//});

//Admin Routes List
//Route::middleware(['auth', 'user-access:admin'])->group(function () {
   // Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
//});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home2', [App\Http\Controllers\Home2Controller::class, 'index'])->name('home2');
