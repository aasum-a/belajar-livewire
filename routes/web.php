<?php

use App\Livewire\Counter;
use App\Livewire\SearchUsers;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/counter', Counter::class);
Route::get('/search-users', SearchUsers::class);
