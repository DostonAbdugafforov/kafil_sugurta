<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\JobApplicationController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/faq', 'faq')->name('faq');
Route::view('/team', 'team')->name('team');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/team', [TeamController::class, 'index'])->name('team');

Route::get('/karyera', [JobApplicationController::class, 'show'])->name('careers');
Route::post('/karyera', [JobApplicationController::class, 'store'])->name('careers.store');

Route::get('/news/{news}', [NewsController::class, 'show'])
    ->name('news.show');


Route::get('/services/{slug}', function (string $slug) {
    $allServices = require resource_path('data/services.php');
 
    abort_if(!isset($allServices[$slug]), 404);
 
    return view('service-detail', [
        'service'      => $allServices[$slug],
        'slug'         => $slug,
        'allServices'  => $allServices,
    ]);
})->name('service.detail');

Route::post('/claims/store',[ClaimController::class,'store'])->name('claims.store');

Route::get('/claims', function () {
    return view('claims');
})->name('claims');









