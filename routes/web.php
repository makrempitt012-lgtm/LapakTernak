<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TernakController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminTernakController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\FavoritController;




// DETAIL PESANAN USER

Route::get(
'/pesanan/{id}',
[
PesananController::class,
'detail'
]);

// FAVORIT


Route::get(
'/favorit/{id}',
[
FavoritController::class,
'tambah'
]);



Route::get(
'/favorit',
[
FavoritController::class,
'index'
]);

// ADMIN PESANAN


Route::get(
'/admin/pesanan',
[
AdminPesananController::class,
'index'
]);



Route::post(
'/admin/pesanan/status/{id}',
[
AdminPesananController::class,
'updateStatus'
]);


// ADMIN TERNAK


Route::get(
'/admin/ternak',
[
AdminTernakController::class,
'index'
]);



Route::get(
'/admin/ternak/tambah',
[
AdminTernakController::class,
'create'
]);



Route::post(
'/admin/ternak',
[
AdminTernakController::class,
'store'
]);




Route::get(
'/admin/ternak/edit/{id}',
[
AdminTernakController::class,
'edit'
]);




Route::post(
'/admin/ternak/update/{id}',
[
AdminTernakController::class,
'update'
]);




Route::get(
'/admin/ternak/delete/{id}',
[
AdminTernakController::class,
'destroy'
]);


// ADMIN

Route::middleware(['admin'])->group(function(){



Route::get('/admin',
[
AdminController::class,
'index'
]);

Route::get(
'/admin/user',
[
AdminUserController::class,
'index'
]);




Route::get(
'/admin/user/delete/{id}',
[
AdminUserController::class,
'destroy'
]);

Route::get('/admin/ternak',
[
AdminTernakController::class,
'index'
]);



Route::get('/admin/pesanan',
[
AdminPesananController::class,
'index'
]);



});

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/


Route::get('/',
[
    TernakController::class,
    'index'
])
->name('home');



Route::get('/home',
[
    TernakController::class,
    'index'
]);


Route::get('/ternak/{id}',
[
    TernakController::class,
    'detail'
])
->name('ternak.detail');


// HALAMAN SEMUA TERNAK

Route::get(
'/ternak',
[
TernakController::class,
'index'
]);




// PESANAN USER

Route::get(
'/pesanan',
[
PesananController::class,
'index'
]);

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/


Route::get('/register',
[
    AuthController::class,
    'registerPage'
])
->name('register');



Route::post('/register',
[
    AuthController::class,
    'register'
]);








/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/


Route::get('/login',
[
    AuthController::class,
    'loginPage'
])
->name('login');



Route::post('/login',
[
    AuthController::class,
    'login'
]);




// CHECKOUT

Route::get('/checkout/{id}',
[
    PesananController::class,
    'checkout'
])
->name('checkout');




Route::post('/checkout',
[
    PesananController::class,
    'store'
])
->name('checkout.store');

Route::get('/pesanan',
[
    PesananController::class,
    'index'
])
->name('pesanan');

Route::post('/pesanan/batal/{id}',
[
    PesananController::class,
    'batal'
])
->name('pesanan.batal');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/


Route::get('/logout',
[
    AuthController::class,
    'logout'
])
->name('logout');