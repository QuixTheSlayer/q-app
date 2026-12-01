<?php

use Illuminate\Support\Facades\Route;

Route::get('/landing-page-builder/landing-page-builder/{id}', fn () => view('landing'))->whereNumber('id');

Route::prefix('landing-page-builder/landing-page-builder')->controller(\App\Http\Controllers\LandingPageBuilderController::class)->group(function () {
    Route::get('get_landingpage_list', 'index');
    Route::get('get_landingpage_data/{id}', 'show');
    Route::delete('get_landingpage_data/{id}', 'reset');
    Route::match(['post', 'put'], 'save/{id}', 'save');
});
