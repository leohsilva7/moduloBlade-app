<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('view', function (){
    $users = User::all();
    $client = User::first();
    return view('site.home', [
        'users' => $users,
        'client' => $client,
        'message' => "<strong>Olá $client->name</strong>",
    ]);
});
Route::get('/form', function (){
    return view('form', [
        'terms' => false,
        'isAdmin' => false,
        'versions' => ['8.0', '8.1', '8.2'],
        'appVersion' => '8.2',
    ]);
});
Route::post('/form/data', function (Request $request){
    dd($request->all());
})->name('test.required');
