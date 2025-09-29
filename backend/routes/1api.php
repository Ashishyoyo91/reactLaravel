<?php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/users', function () {
    $u =  User::all();
    dd($u);
    return response()->json([
        'items' => User::all()
    ]);
});
