<?php

use Livewire\Volt\Volt;

// Halaman utama
Volt::route('/', 'home.indek');

// Halaman produk
Volt::route('/produk', 'produk.produk');

// Halaman pembelian
Volt::route('/pembelian', 'pembelian.pembelian');

// Halaman cart
Volt::route('/cart', 'cart.cart');

// Halaman login (Livewire)
use App\Http\Livewire\Register\RegisterPelanggan;
use App\Http\Livewire\Auth\LoginPelanggan;

Volt::route('/register', RegisterPelanggan::class);
Volt::route('/login', LoginPelanggan::class);
