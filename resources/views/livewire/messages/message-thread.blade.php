<div class="bg-white rounded-lg shadow-lg flex flex-col h-[600px]" wire:poll.3s="refreshThread">
    @if($userId && $otherUser)
        <!-- Thread Header -->
        <div class="p-4 border-b border-gray-200 bg-gray-50 flex items-center space-x-3">
            <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">
                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $otherUser->name }}</h3>
                <p class="text-sm text-gray-500">{{ $otherUser->email }}</p>
            </div>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            @forelse($messages as $message)
                @php
                    $isSender = $message->sender_id === auth()->id();
                @endphp
                <div class="flex {{ $isSender ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs lg:max-w-md">
                        <div class="px-4 py-2 rounded-2xl {{ $isSender ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-gray-200 text-gray-900 rounded-bl-none' }}">
                            <p class="text-sm break-words">{{ $message->content }}</p>
                        </div>
                        <div class="flex items-center mt-1 space-x-2 {{ $isSender ? 'justify-end' : 'justify-start' }}">
                            <p class="text-xs text-gray-400">{{ $message->created_at->format('g:i A') }}</p>
                            @if($isSender && $message->is_read)
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex items-center justify-center h-full text-gray-500">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <p class="mt-2 text-sm">No messages yet. Start the conversation!</p>
                    </div>
                </div>
            @endforelse
        </div>
    @else
        <!-- Empty State -->
        <div class="flex-1 flex items-center justify-center text-gray-500 p-8">
            <div class="text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <p class="mt-4 text-lg font-medium">Select a conversation to view messages</p>
                <p class="mt-1 text-sm">Or start a new conversation using the form below</p>
            </div>
        </div>
    @endif
</div>
