<div class="bg-white rounded-lg shadow-lg h-[600px] overflow-y-auto" wire:poll.5s>
    <div class="p-4 border-b border-gray-200 bg-gray-50">
        <h3 class="text-lg font-semibold text-gray-900">Conversations</h3>
    </div>
    
    <div class="divide-y divide-gray-200">
        @forelse($conversations as $conversation)
            @php
                $otherUser = $conversation->sender_id === auth()->id() ? $conversation->receiver : $conversation->sender;
                $isSelected = $selectedUserId === $otherUser->id;
            @endphp
            <div wire:click="selectConversation({{ $otherUser->id }})" 
                 class="p-4 hover:bg-gray-50 cursor-pointer transition-colors {{ $isSelected ? 'bg-indigo-50 border-l-4 border-indigo-600' : '' }}">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold text-lg">
                            {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $otherUser->name }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ Str::limit($conversation->content, 40) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $conversation->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$conversation->is_read && $conversation->receiver_id === auth()->id())
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center justify-center h-2 w-2 rounded-full bg-indigo-600"></span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <p class="mt-2 text-sm">No conversations yet. Start messaging!</p>
            </div>
        @endforelse
    </div>
</div>
