<?php

namespace App\Livewire\Messages;

use App\Services\MessageService;
use Livewire\Component;

class MessageList extends Component
{
    public $conversations = [];
    public ?int $selectedUserId = null;

    protected MessageService $messageService;

    public function boot(MessageService $messageService): void
    {
        $this->messageService = $messageService;
    }

    public function mount(): void
    {
        $this->loadConversations();
    }

    public function loadConversations(): void
    {
        $this->conversations = $this->messageService
            ->getUserConversations(auth()->id());
    }

    public function selectConversation(int $userId): void
    {
        $this->selectedUserId = $userId;
        $this->dispatch('conversation-selected', userId: $userId);
    }

    public function render()
    {
        return view('livewire.messages.message-list');
    }
}
