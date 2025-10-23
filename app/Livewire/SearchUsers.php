<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

#[On('user-created', '$refresh')]
#[On('user-updated', '$refresh')]
class SearchUsers extends Component
{
    public $search = '';

    #[On('user-created', '$refresh')]
    public function render()
    {
        $users = User::where('name', 'like', '%' . $this->search . '%')->get();
        return view('livewire.search-users', [
            'users' => $users
        ]);
    }

    public function delete($id)
    {
        $user = User::find($id);

        if ($user) {
            $user->delete();
            $this->dispatch('user-deleted', 'User berhasil dihapus.');
        }
    }
}
