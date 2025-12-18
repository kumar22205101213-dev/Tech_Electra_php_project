<?php

use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;



Route::get('/index', function () {
    return view('index');
});
Route::get('/', function () {
    return view('index');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/Airpods', function () {
    return view('Airpods');
});
Route::get('/checkout', function () {
    return view('checkout');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/ipad', function () {
    return view('ipad');
});
Route::get('/Iphone13', function () {
    return view('Iphone13');
});
Route::get('/laptop', function () {
    return view('laptop');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/product', function () {
    return view('product');
});
Route::get('/register', function () {
    return view('register');
});




//admin and admin_login

Route::get('/admin_login', function () {
    return view('admin_login');
});

Route::get('/admin_dashboard', function () {
    return view('admin_dashboard');
});






use App\Http\Controllers\AuthController;

Route::get('/register',[AuthController::class,'registerView']);
Route::post('/register-store',[AuthController::class,'registerStore']);

Route::get('/login',[AuthController::class,'loginView']);
Route::post('/login-check',[AuthController::class,'loginCheck']);


Route::get('/index', function () {
    return view('index');
});



//checkout

use App\Http\Controllers\CheckoutController;

Route::post('/checkout-store', [CheckoutController::class, 'store'])->name('checkout.store');




//dashboard

use App\Http\Controllers\AdminController;


Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/register-data', [AdminController::class, 'getRegisterData']);
Route::get('/admin/order-data', [AdminController::class, 'getOrderData']);
Route::delete('/admin/register-delete/{id}', [AdminController::class, 'deleteRegister']);
Route::delete('/admin/order-delete/{id}', [AdminController::class, 'deleteOrder']);

Route::post('/admin/register-store', [AdminController::class, 'storeRegister']);
Route::put('/admin/register-update/{id}', [AdminController::class, 'updateRegister']);


// New Logout Route (Add this)
Route::get('/logout', [AuthController::class, 'logout']);