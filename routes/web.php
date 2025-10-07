<?php

use App\Http\Controllers\Site\PageController;

Route::get('/', [PageController::class, 'home'])->name('site.index');
Route::view('/about', 'site.about')->name('site.about');
Route::view('/services', 'site.services')->name('site.services');
Route::view('/service-a', 'site.service-a')->name('site.service-a');
Route::view('/service-b', 'site.service-b')->name('site.service-b');
