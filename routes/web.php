<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {return redirect('/siswa');});
Route::get('/login', function () {return redirect('/siswa/login');})->name('login');
