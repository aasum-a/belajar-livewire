<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\Attributes\On;

class EditUser extends Component
{
    public ?User $user;

    #[Rule('required|min:3')]
    public $name = '';

    #[Rule('required|email')]
    public $email = '';

    public function mount()
    {
        $this->user = null;
    }

    #[On('edit-user')]
    public function loadUser(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
        ]);

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $this->cancelEdit();
        $this->dispatch('user-updated');
    }

    public function cancelEdit()
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.edit-user');
    }
}
