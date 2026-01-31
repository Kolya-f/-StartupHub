@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-0">
        <!-- Chat sidebar -->
        <div class="col-md-3 border-end bg-light">
            <div class="d-flex flex-column h-100">
                <!-- Chat header -->
                <div class="p-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">{{ $chat->name }}</h5>
                            <div class="small text-muted">
                                @if($chat->is_private)
                                <span class="badge bg-warning">Private</span>
                                @endif
                                <span class="ms-2">
                                    <i class="bi bi-people"></i> {{ $participants->count() }} online
                                </span>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('chats.manage', $chat) }}">
                                        <i class="bi bi-person-gear"></i> Manage Participants
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#inviteModal">
                                        <i class="bi bi-person-plus"></i> Invite User
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('chats.leave', $chat) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Leave this chat?')">
                                            <i class="bi bi-box-arrow-right"></i> Leave Chat
                                        </button>
                                    </form>
                                </li>
                                @if(auth()->id() === $chat->user_id || auth()->user()->is_admin)
                                <li>
                                    <form action="{{ route('chats.destroy', $chat) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Delete this chat room?')">
                                            <i class="bi bi-trash"></i> Delete Chat
                                        </button>
                                    </form>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <p class="small text-muted mb-0 mt-2">{{ $chat->description }}</p>
                </div>

                <!-- Participants list -->
                <div class="flex-grow-1 p-3" style="overflow-y: auto;">
                    <h6 class="small text-uppercase text-muted mb-3">Online Now</h6>
                    <div class="list-group list-group-flush">
                        @foreach($participants as $participant)
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex align-items-center">
                                <div class="position-relative">
                                    <img src="{{ $participant->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($participant->name) }}" 
                                         class="rounded-circle" width="32" height="32" alt="{{ $participant->name }}">
                                    <span class="position-absolute bottom-0 end-0 bg-success rounded-circle" style="width: 8px; height: 8px;"></span>
                                </div>
                                <div class="ms-3">
                                    <div class="small">{{ $participant->name }}</div>
                                    <div class="extra-small text-muted">
                                        {{ $participant->chat_messages_count }} messages
                                    </div>
                                </div>
                                @if($participant->pivot->is_admin)
                                <span class="ms-auto badge bg-primary">Admin</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Chat info -->
                <div class="p-3 border-top bg-white">
                    <div class="small text-muted">
                        <div class="mb-1">
                            <i class="bi bi-clock"></i> 
                            Created {{ $chat->created_at->diffForHumans() }}
                        </div>
                        @if($chat->channel)
                        <div>
                            <i class="bi bi-tag"></i> 
                            Channel: {{ $chat->channel->name }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat messages -->
        <div class="col-md-9">
            <div class="d-flex flex-column h-100">
                <!-- Messages container -->
                <div class="flex-grow-1 p-3" id="messagesContainer" style="overflow-y: auto;">
                    @if($messages->count() > 0)
                        @foreach($messages as $message)
                        <div class="message-item mb-3" id="message-{{ $message->id }}">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <img src="{{ $message->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($message->user->name) }}" 
                                         class="rounded-circle" width="32" height="32" alt="{{ $message->user->name }}">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex align-items-baseline">
                                        <strong>{{ $message->user->name }}</strong>
                                        <small class="text-muted ms-2">{{ $message->created_at->format('H:i') }}</small>
                                        @if($message->user_id === $chat->user_id)
                                        <span class="badge bg-info ms-2">Creator</span>
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        {{ $message->message }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-chat-text display-1 text-muted"></i>
                            <h5 class="mt-3 text-muted">No messages yet</h5>
                            <p class="text-muted">Be the first to say something!</p>
                        </div>
                    @endif
                </div>

                <!-- Message input -->
                <div class="border-top p-3 bg-white">
                    <form id="messageForm" action="{{ route('chats.message.send', $chat) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control" 
                                   id="messageInput" 
                                   name="message" 
                                   placeholder="Type your message..." 
                                   autocomplete="off"
                                   required>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Send
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Invite Modal -->
<div class="modal fade" id="inviteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('chats.invite', $chat) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Invite User to Chat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Select User</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">Choose a user...</option>
                            @foreach(\App\Models\User::where('id', '!=', auth()->id())->get() as $user)
                                @if(!$chat->isParticipant($user->id))
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_admin" id="is_admin">
                        <label class="form-check-label" for="is_admin">
                            Make user an admin
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Invite</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-scroll to bottom
function scrollToBottom() {
    const container = document.getElementById('messagesContainer');
    container.scrollTop = container.scrollHeight;
}

// Send message via AJAX
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ message: message })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Add message to chat
            const messagesContainer = document.getElementById('messagesContainer');
            const message = data.message;
            
            const messageHtml = `
                <div class="message-item mb-3" id="message-${message.id}">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <img src="${message.user.avatar || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(message.user.name)}" 
                                 class="rounded-circle" width="32" height="32" alt="${message.user.name}">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex align-items-baseline">
                                <strong>${message.user.name}</strong>
                                <small class="text-muted ms-2">Just now</small>
                            </div>
                            <div class="mt-1">
                                ${message.message}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            messagesContainer.innerHTML += messageHtml;
            input.value = '';
            scrollToBottom();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error sending message');
    });
});

// Auto-refresh messages every 5 seconds
setInterval(function() {
    fetch('{{ route("chats.show", $chat) }}?messages_only=1')
        .then(response => response.text())
        .then(html => {
            // Update messages container (simplified implementation)
            console.log('Refreshed messages');
        });
}, 5000);

// Initial scroll to bottom
window.addEventListener('load', scrollToBottom);
</script>
@endpush
