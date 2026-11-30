<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('landing-page-builder')->controller(\App\Http\Controllers\LandingPageBuilderController::class)->group(function () {
    Route::get('get_landingpage_list', 'index');
    Route::get('get_landingpage_data/{id}', 'show');
    Route::delete('get_landingpage_data/{id}', 'reset');
    Route::match(['post', 'put'], 'save/{id}', 'save');
});

// Editor page. Declared after the API group so it can't shadow get_landingpage_list;
// the builder reads the page id from the last URL segment.
Route::get('/landing-page-builder/{id}', fn () => view('landing'))->whereNumber('id');
