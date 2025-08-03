<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class Login extends Component
{
    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app', [
                'title' => 'Login page | My Application',
                'description' => 'Login to your account to access exclusive features.',
                'keywords' => 'login, authentication, user account',
            ]);
    }
}
