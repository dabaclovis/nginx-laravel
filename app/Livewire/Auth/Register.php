<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class Register extends Component
{
    public function render()
    {
        return view('livewire.auth.register')
            ->layout('components.layouts.app', [
                'title' => 'Register page | My Application',
                'description' => 'Create a new account to access exclusive features.',
                'keywords' => 'register, signup, user account',
            ]);
    }
}
