<x-layout.app>
    <x-slot name="heading">User Management</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-white mb-2">Manage Users</h2>
            <p class="text-indigo-100">View, edit, and manage all users in the system</p>
        </div>

        <!-- Users Table -->
        <livewire:admin.users-table />
    </div>
</x-layout.app>

