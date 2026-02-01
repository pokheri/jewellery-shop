<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.base');
})->name('home');





Route::view('/login', 'pages.auth.login')->name('login');
Route::view('/register', 'pages.auth.register')->name('register');



// Route::view('/one', 'auth.authentication-base');

// Route::get('/test', function () {

//     $response = Http::withHeaders([
//         'apikey' => config('services.supabase.anon_key'),
//         'Authorization' => 'Bearer ' . config('services.supabase.anon_key'),
//     ])->get(
//         config('services.supabase.url') . '/rest/v1/test_connection'
//     );

//     return response()->json([
//         'status' => $response->status(),
//         'data' => $response->json(),
//         'raw' => $response->body(),
//     ]);
// });
