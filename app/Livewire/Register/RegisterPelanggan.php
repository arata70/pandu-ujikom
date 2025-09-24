<?php

namespace App\Http\Livewire\Register;

use Livewire\Component;
use App\Models\User; // model untuk menyimpan data
use Illuminate\Support\Facades\Hash;

class RegisterPelanggan extends Component
{
    public $username, $name, $email, $alamat, $password;

    public function register()
    {
        $this->validate([
            'username' => 'required|string|unique:users,username',
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'alamat' => 'required|string',
            'password' => 'required|min:8',
        ]);

        User::create([
            'username' => $this->username,
            'name' => $this->name,
            'email' => $this->email,
            'alamat' => $this->alamat,
            'password' => Hash::make($this->password),
        ]);

        session()->flash('success', 'Registrasi berhasil! Silahkan login.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.register.register-pelanggan');
    }
}
