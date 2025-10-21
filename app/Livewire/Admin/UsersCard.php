<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class UsersCard extends Component
{
    public int $userCount = 0;

    public function mount(): void
    {
        $this->userCount = User::count();
    }

    public function render()
    {
        return view('livewire.admin.users-card');
    }
}
