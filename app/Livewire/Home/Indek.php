<?php

namespace App\Livewire\Home;

use Livewire\Component;

class Indek extends Component
{
    public function render()
    {
        return view('livewire.home.indek')
            ->layout('components.layouts.app'); // pakai app
    }
}
