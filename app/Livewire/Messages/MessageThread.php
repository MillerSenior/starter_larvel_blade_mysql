<?php

namespace App\Livewire\Messages;

use App\Services\MessageService;
use Livewire\Component;
use Livewire\Attributes\On;

class MessageThread extends Component
{
    public ?int $userId = null;
    public $messages = [];
    public $otherUser = null;

    protected MessageService $messageService;

    public function boot(MessageService $messageService): void
    {
        $this->messageService = $messageService;
    }

    #[On('conversation-selected')]
    public function loadThread(int $userId): void
    {
        $this->userId = $userId;
        $this->loadMessages();
        $this->markAsRead();
    }

    #[On('message-sent')]
    public function refreshThread(): void
    {
        if ($this->userId) {
            $this->loadMessages();
        }
    }

    protected function loadMessages(): void
    {
        if ($this->userId) {
            $this->messages = $this->messageService
                ->getConversation(auth()->id(), $this->userId);
            
            $this->otherUser = \App\Models\User::find($this->userId);
        }
    }

    protected function markAsRead(): void
    {
        if ($this->userId) {
            $this->messageService->markConversationAsRead(auth()->id(), $this->userId);
        }
    }

    public function render()
    {
        return view('livewire.messages.message-thread');
    }
}
