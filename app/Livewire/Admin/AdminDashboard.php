<?php

namespace App\Livewire\Admin;

use App\Models\Message;
use App\Models\User;
use Livewire\Component;

class AdminDashboard extends Component
{
    public array $stats = [];

    public function mount(): void
    {
        $this->stats = [
            'total_users' => User::count(),
            'admin_users' => User::admins()->count(),
            'regular_users' => User::regular()->count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'unread_messages' => Message::where('receiver_id', auth()->id())
                ->unread()
                ->count(),
            'total_messages' => Message::count(),
        ];
    }

    public function render()
    {
        return view('livewire.admin.admin-dashboard');
    }
}
