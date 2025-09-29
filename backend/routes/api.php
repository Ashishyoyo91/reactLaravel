<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users', function () {
    // $u =  User::all();
    // dd($u);
    return response()->json([
        'items' => User::all()
    ]);
});


Route::get('/migrations', function () {
    // $u =  Migrations::all();
    // dd(hi);
    return response()->json([
        'items' => User::all()
    ]);
});