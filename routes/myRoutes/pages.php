<?php

use App\Livewire\Pages\About;
use App\Livewire\Pages\Contact;
use App\Livewire\Pages\Index;
use Illuminate\Support\Facades\Route;



Route::get('/', Index::class)->name('pages.index');
Route::get('about', About::class)->name('pages.about');
Route::get('contact', Contact::class)->name('pages.contact');
