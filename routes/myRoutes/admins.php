<?php

use App\Livewire\Admins\Dashboard;
use App\Livewire\Admins\Setting;
use Illuminate\Support\Facades\Route;

Route::get('admins/dashboard', Dashboard::class)->name('admins.dashboard');
Route::get('admins/settings', Setting::class)->name('admins.settings');