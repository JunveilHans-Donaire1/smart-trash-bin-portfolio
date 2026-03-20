<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmartBinController;

Route::get('/', [SmartBinController::class, 'dashboard']);

