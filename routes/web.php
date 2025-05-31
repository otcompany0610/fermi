<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/company');

    // return view('welcome');
});
