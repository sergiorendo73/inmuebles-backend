<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InmuebleController;

Route::apiResource('inmuebles', InmuebleController::class);


