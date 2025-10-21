<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';
    public ?int $editingUserId = null;
    public array $editForm = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function edit(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->editingUserId = $userId;
        $this->editForm = [
            'name' => $user->name,
            'email' => $user->email,
        ];
    }

    public function cancelEdit(): void
    {
        $this->editingUserId = null;
        $this->editForm = [];
    }

    public function save(): void
    {
        $this->validate([
            'editForm.name' => 'required|string|max:255',
            'editForm.email' => 'required|email|unique:users,email,' . $this->editingUserId,
        ]);

        $user = User::findOrFail($this->editingUserId);
        $user->update($this->editForm);

        $this->cancelEdit();
        session()->flash('success', 'User updated successfully!');
    }

    public function toggleRole(int $userId): void
    {
        $user = User::findOrFail($userId);
        
        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot change your own role!');
            return;
        }

        $user->role = $user->role === UserRole::Admin ? UserRole::Regular : UserRole::Admin;
        $user->save();

        session()->flash('success', 'User role updated successfully!');
    }

    public function delete(int $userId): void
    {
        $user = User::findOrFail($userId);
        
        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot delete your own account!');
            return;
        }

        $user->delete();
        session()->flash('success', 'User deleted successfully!');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.users-table', compact('users'));
    }
}
