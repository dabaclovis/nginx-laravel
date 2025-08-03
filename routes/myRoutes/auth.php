<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Route;

Route::get('auths/login', Login::class)->name('auth.login');
Route::get('auths/register', Register::class)->name('auth.register');