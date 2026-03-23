<?php

use App\Http\Controllers\Project\PageController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Aulas 07.1 até 07.10

Route::get('view', function (){
    $users = User::all();
    $client = User::first();
    return view('home', [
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
Route::get('site', function (){
    $users = User::all();
    return view('site.home', ['isAdmin' => true, 'users' => $users, 'realties' => []]);
});
Route::get('/users', function (){
    $users = User::paginate(5);
    return view('site.pagination', compact('users'));
});
Route::get('/components', function (){
    $users = User::all();
    return view('component', ['users' => $users]);
});

// 07.11 para frente

Route::get('/', [PageController::class, 'home'])->name('project.home');
Route::get('/contato', [PageController::class, 'contact'])->name('project.contact');
