<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.base');
});


Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/test', 'auth.register-real');


Route::view('/one', 'auth.authentication-base');
