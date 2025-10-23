<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Rule;
use App\Models\User;

class CreateUser extends Component
{

    #[Rule('required|min:3')]
    public $name = '';

    #[Rule('required|email|unique:users')]
    public $email = '';

    #[Rule('required|min:6')]
    public $password = '';

    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password)
        ]);

        $this->reset(['name', 'email', 'password']);
        session()->flash('success', 'User created successfully');

        $this->dispatch('user-created');
    }

    public function render()
    {
        return view('livewire.create-user');
    }
}
