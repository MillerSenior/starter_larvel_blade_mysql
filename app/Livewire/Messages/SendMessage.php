<?php

namespace App\Livewire\Messages;

use App\Models\User;
use App\Services\MessageService;
use Livewire\Component;

class SendMessage extends Component
{
    public ?int $receiverId = null;
    public string $content = '';
    public $users = [];

    protected MessageService $messageService;

    public function boot(MessageService $messageService): void
    {
        $this->messageService = $messageService;
    }

    public function mount(): void
    {
        $this->users = User::where('id', '!=', auth()->id())
            ->select('id', 'name', 'email')
            ->get();
    }

    public function send(): void
    {
        $this->validate([
            'receiverId' => 'required|exists:users,id',
            'content' => 'required|string|max:5000',
        ]);

        $this->messageService->sendMessage(
            auth()->id(),
            $this->receiverId,
            $this->content
        );

        $this->content = '';
        $this->dispatch('message-sent');
        session()->flash('success', 'Message sent successfully!');
    }

    public function render()
    {
        return view('livewire.messages.send-message');
    }
}
