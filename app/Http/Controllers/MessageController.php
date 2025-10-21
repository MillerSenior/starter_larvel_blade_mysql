<?php

namespace App\Http\Controllers;

use App\Services\MessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function __construct(
        protected MessageService $messageService
    ) {}

    /**
     * Display the messages page.
     */
    public function index(): View
    {
        return view('pages.messages');
    }

    /**
     * Store a new message.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:5000',
        ]);

        $this->messageService->sendMessage(
            auth()->id(),
            $validated['receiver_id'],
            $validated['content']
        );

        return redirect()->back()->with('success', 'Message sent successfully!');
    }
}
