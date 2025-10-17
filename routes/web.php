<?php

use Illuminate\Support\Facades\Route;
use App\Events\MyEvent;


Route::get('/', function () {
    return view('welcome');
});

