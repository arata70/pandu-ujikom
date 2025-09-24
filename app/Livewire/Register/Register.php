<?php

namespace App\Livewire\Register;

use Livewire\Component;

class Register extends Component
{
    public function render()
    {
        return view('livewire.register.register')
            ->layout('components.layouts.guest'); // pakai guest
    }
}
