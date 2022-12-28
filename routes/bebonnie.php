<?php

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


Route::controller(\App\Http\Controllers\BebonnieController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('home', 'index')->name('home');
    Route::get('products/{catName?}', 'product')->name('product');
    Route::get('product-detail/{prodName?}', 'productDetail')->name('productDetail');
    Route::get('product-auto-search', 'productAutoSearch')->name('productAutoSearch');
    Route::get('product-search-list', 'productSearchList')->name('productSearchList');


    Route::match(['get', 'post'], 'login', 'login')->name('login')->middleware('guest');
    Route::match(['get', 'post'], 'registration', 'register')->name('register');
    Route::match(['get', 'post'], 'forgot-password', 'forgotPassword')->name('forgotPassword');

    Route::post('add-to-cart', 'addToCart')->name('addToCart');
    Route::get('cart-list', 'cartList')->name('cartList');
    Route::get('update-cart', 'updateCart')->name('updateCart');
    Route::get('delete-cart/{cartId}', 'deleteCart')->name('deleteCart');

    Route::group(['middleware' => 'auth'], function () {

        Route::get('order', 'order')->name('order');
        Route::get('order-success', 'orderSuccess')->name('orderSuccess');
        Route::get('logout', 'logout')->name('logout');
    });

    Route::get('{cms}', 'cmsPage')->name('cmsPage');
});
