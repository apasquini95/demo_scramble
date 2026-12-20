<?php

use App\Http\Controllers\MyController;
use Illuminate\Support\Facades\Route;

Route::get('my-handler', [MyController::class, 'myHandler']);