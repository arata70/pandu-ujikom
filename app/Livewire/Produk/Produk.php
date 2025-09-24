<?php

namespace App\Livewire\Produk;

use Livewire\Component;

class Produk extends Component
{
    public function render()
    {
        return view('livewire.produk.produk')
            ->layout('components.layouts.app'); // pakai app
    }
}
