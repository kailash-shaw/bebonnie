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


Route::controller(\App\Http\Controllers\FrontendController::class)->group(function () {
    /*Route::get('/', 'index');
    Route::get('home', 'index')->name('home');
    Route::get('services/{id?}', 'services')->name('services');
    Route::get('management/{id?}', 'management')->name('management');
    Route::get('contact-us', 'contactUs')->name('contactUs');
    Route::get('about-us', 'aboutUs')->name('aboutUs');
    Route::get('testimonial/{id?}', 'testimonial')->name('testimonial');
    Route::post('user-feedback', 'userFeedback')->name('userFeedback');
    Route::post('news-letter', 'newsLetterPost')->name('newsLetterPost');*/
});


Route::get('clear', function () {
    \Artisan::call('view:clear');
    \Artisan::call('route:clear');
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');

    echo "clear";
});
