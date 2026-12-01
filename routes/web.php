<?php

use Developerawam\Calender\Http\Controllers\CalenderAssetController;
use Illuminate\Support\Facades\Route;

Route::get('calender-assets/calender.css', CalenderAssetController::class)
    ->name('calender.assets.css');
