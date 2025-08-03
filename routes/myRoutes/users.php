<?php

use App\Livewire\Users\Profile;
use App\Livewire\Users\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('users/dashbaord', Dashboard::class)->name('users.dashboard');
Route::get('users/profile', Profile::class)->name('users.profile');