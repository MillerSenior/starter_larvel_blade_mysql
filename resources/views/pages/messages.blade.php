<x-layout.app>
    <x-slot name="heading">Messages</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Message List (Left Side) -->
        <div class="lg:col-span-1">
            <livewire:messages.message-list />
        </div>

        <!-- Message Thread (Right Side) -->
        <div class="lg:col-span-2 space-y-6">
            <livewire:messages.message-thread />
            <livewire:messages.send-message />
        </div>
    </div>
</x-layout.app>

