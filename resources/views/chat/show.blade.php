@extends('layouts.app')

@section('title', 'Chat')

@section('styles')
<style>
.chat-container {
    height: calc(100vh - 200px);
}
.message-bubble {
    max-width: 70%;
    word-wrap: break-word;
}
</style>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Chat Header -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="p-6 border-b">
            <div class="flex items-center space-x-4">
                <a href="/chat" class="md:hidden text-gray-600 hover:text-blue-600">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <img src="{{ $otherParticipant->profile_photo_url }}" alt="{{ $otherParticipant->name }}" 
                     class="w-10 h-10 rounded-full">
                <div>
                    <h2 class="font-bold text-gray-800">{{ $otherParticipant->name }}</h2>
                    <p class="text-sm text-gray-500">
                        @if($conversation->exchange)
                        Exchange: {{ $conversation->exchange->requestedSkill->skill->name }} ↔ {{ $conversation->exchange->offeredSkill->skill->name }}
                        @else
                        Direct Message
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Sidebar (hidden on mobile) -->
        <div class="hidden lg:block">
            <div class="bg-white rounded-xl shadow">
                <div class="p-4 border-b">
                    <h3 class="font-semibold text-gray-800">Conversations</h3>
                </div>
                <div class="divide-y max-h-[600px] overflow-y-auto">
                    @foreach(Auth::user()->conversations as $conv)
                    <a href="/chat/{{ $conv->id }}" class="block p-4 hover:bg-gray-50 {{ $conv->id == $conversation->id ? 'bg-blue-50' : '' }}">
                        <div class="flex items-center space-x-3">
                            @php
                                $other = $conv->participants->where('id', '!=', Auth::id())->first();
                            @endphp
                            <img src="{{ $other->profile_photo_url }}" alt="{{ $other->name }}" class="w-10 h-10 rounded-full">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 truncate">{{ $other->name }}</p>
                                @if($conv->messages->first())
                                <p class="text-sm text-gray-500 truncate">{{ $conv->messages->first()->body }}</p>
                                @endif
                            </div>
                            @if($conv->messages->where('read_at', null)->where('user_id', '!=', Auth::id())->count() > 0)
                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-xl shadow chat-container flex flex-col">
                <!-- Messages Container -->
                <div id="messagesContainer" class="flex-1 overflow-y-auto p-6 space-y-4">
                    @foreach($conversation->messages as $message)
                    <div class="flex {{ $message->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                        <div class="flex max-w-[70%] {{ $message->user_id == Auth::id() ? 'flex-row-reverse' : '' }}">
                            @if($message->user_id != Auth::id())
                            <img src="{{ $message->user->profile_photo_url }}" alt="{{ $message->user->name }}" 
                                 class="w-8 h-8 rounded-full mt-1 mr-2">
                            @endif
                            
                            <div class="{{ $message->user_id == Auth::id() ? 'mr-2' : 'ml-2' }}">
                                @if($message->user_id != Auth::id())
                                <p class="text-xs text-gray-500 mb-1">{{ $message->user->name }}</p>
                                @endif
                                
                                <div class="{{ $message->user_id == Auth::id() 
                                    ? 'bg-blue-600 text-white rounded-l-xl rounded-tr-xl' 
                                    : 'bg-gray-100 text-gray-800 rounded-r-xl rounded-tl-xl' }} p-3">
                                    {{ $message->body }}
                                </div>
                                
                                <p class="text-xs text-gray-500 mt-1 text-right">
                                    {{ $message->created_at->format('h:i A') }}
                                    @if($message->user_id == Auth::id() && $message->read_at)
                                    <i class="fas fa-check ml-1 text-blue-500"></i>
                                    @endif
                                </p>
                            </div>
                            
                            @if($message->user_id == Auth::id())
                            <img src="{{ $message->user->profile_photo_url }}" alt="{{ $message->user->name }}" 
                                 class="w-8 h-8 rounded-full mt-1 ml-2">
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Message Input -->
                <div class="border-t p-4">
                    <form id="messageForm" class="flex items-center space-x-3">
                        @csrf
                        <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
                        
                        <div class="flex-1">
                            <input type="text" name="message" id="messageInput" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Type your message..." autocomplete="off">
                        </div>
                        
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messagesContainer');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    
    // Scroll to bottom
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    
    // Setup Pusher for real-time chat
    const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
        cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
        encrypted: true
    });
    
    // Subscribe to conversation channel
    const channel = pusher.subscribe('presence-conversation.{{ $conversation->id }}');
    
    channel.bind('message.sent', function(data) {
        addMessageToChat(data);
    });
    
    // Handle message form submission
    messageForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;
        
        fetch('/chat/message', {
            method: 'POST',
            body: new FormData(messageForm),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                messageInput.focus();
            }
        })
        .catch(error => {
            console.error('Error sending message:', error);
        });
    });
    
    function addMessageToChat(data) {
        const isOwnMessage = data.user_id == {{ Auth::id() }};
        
        const messageElement = document.createElement('div');
        messageElement.className = `flex ${isOwnMessage ? 'justify-end' : 'justify-start'}`;
        
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
        
        messageElement.innerHTML = `
            <div class="flex max-w-[70%] ${isOwnMessage ? 'flex-row-reverse' : ''}">
                ${!isOwnMessage ? `
                <img src="${data.user_photo_url || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.user_name)}" 
                     alt="${data.user_name}" class="w-8 h-8 rounded-full mt-1 mr-2">
                ` : ''}
                
                <div class="${isOwnMessage ? 'mr-2' : 'ml-2'}">
                    ${!isOwnMessage ? `<p class="text-xs text-gray-500 mb-1">${data.user_name}</p>` : ''}
                    
                    <div class="${isOwnMessage 
                        ? 'bg-blue-600 text-white rounded-l-xl rounded-tr-xl' 
                        : 'bg-gray-100 text-gray-800 rounded-r-xl rounded-tl-xl'} p-3">
                        ${data.body}
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-1 text-right">
                        ${timeString}
                        ${isOwnMessage ? '<i class="fas fa-check ml-1 text-blue-500"></i>' : ''}
                    </p>
                </div>
                
                ${isOwnMessage ? `
                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" 
                     class="w-8 h-8 rounded-full mt-1 ml-2">
                ` : ''}
            </div>
        `;
        
        messagesContainer.appendChild(messageElement);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Auto-focus message input
    messageInput.focus();
});
</script>
@endsection