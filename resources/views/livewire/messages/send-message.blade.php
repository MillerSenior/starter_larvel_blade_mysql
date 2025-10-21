<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Send New Message</h3>
    
    <form wire:submit="send" class="space-y-4">
        <!-- Receiver Selection -->
        <div>
            <label for="receiver" class="block text-sm font-medium text-gray-700 mb-2">To:</label>
            <select wire:model="receiverId" id="receiver" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Select a user...</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
            @error('receiverId') 
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
            @enderror
        </div>

        <!-- Message Content -->
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Message:</label>
            <textarea wire:model="content" 
                      id="content" 
                      rows="4" 
                      placeholder="Type your message here..." 
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 resize-none"></textarea>
            @error('content') 
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
            @enderror
            <p class="text-sm text-gray-500 mt-1">{{ strlen($content) }}/5000 characters</p>
        </div>

        <!-- Send Button -->
        <div class="flex justify-end">
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                Send Message
            </button>
        </div>
    </form>

    @if (session()->has('success'))
        <div class="mt-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
</div>
