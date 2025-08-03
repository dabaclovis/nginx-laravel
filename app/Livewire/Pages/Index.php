<?php

namespace App\Livewire\Pages;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.pages.index', [
            'users' => \App\Models\User::all(),
        ])
            ->layout('components.layouts.app', [
                'title' => 'Home Page | My Application',
                'description' => 'Welcome to the home page of our application.',
                'keywords' => 'home, application, welcome',
            ]);
    }
}
