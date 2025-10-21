<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class UserCount extends Component
{
    public int $count = 0;

    public function mount(): void
    {
        $this->count = User::count();
    }

    public function render()
    {
        return view('livewire.user-count');
    }
}
