<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CreateController;
// panggil logic nya di controller
use App\Http\Controllers\ReadController;

Route::get('/', function () {
    return view('welcome');
});

// create
// tampilkan form 
Route::get('/create', function (){
    return view('create');
});

// simpan data
Route::post('/create', [CreateController::class, 'index']);

// read
Route::get('/read', [ReadController::class, 'read']);

// update
Route::get('/update/{id}', [CreateController::class, 'edit']);   // tampilkan form
Route::post('/update/{id}', [CreateController::class, 'update']); // simpan perubahan


// delete
Route::get('/delete/{id}', [CreateController::class, 'destroy']);