@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Live Chat Rooms</h1>
            <p class="text-muted mb-0">Join live conversations with fellow entrepreneurs</p>
        </div>
        @auth
        <a href="{{ route('chats.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create Chat Room
        </a>
        @endauth
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="row">
                @foreach($chats as $chat)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border hover-shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <a href="{{ route('chats.show', $chat) }}" class="text-decoration-none">
                                            {{ $chat->name }}
                                        </a>
                                        @if($chat->is_private)
                                        <span class="badge bg-warning ms-2">Private</span>
                                        @endif
                                    </h5>
                                    <p class="small text-muted mb-2">{{ Str::limit($chat->description, 80) }}</p>
                                </div>
                                @if($chat->channel)
                                <span class="badge bg-info">{{ $chat->channel->name }}</span>
                                @endif
                            </div>
                            
                            <div class="d-flex align-items-center small text-muted mb-3">
                                <img src="{{ $chat->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($chat->user->name) }}" 
                                     class="rounded-circle me-2" width="24" height="24" alt="{{ $chat->user->name }}">
                                <span>Created by {{ $chat->user->name }}</span>
                            </div>
                            
                            <div class="d-flex justify-content-between small text-muted">
                                <div>
                                    <i class="bi bi-people"></i> {{ $chat->participants_count }} online
                                </div>
                                <div>
                                    <i class="bi bi-chat"></i> {{ $chat->messages_count }} messages
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Created {{ $chat->created_at->diffForHumans() }}</small>
                                <a href="{{ route('chats.show', $chat) }}" class="btn btn-sm btn-outline-primary">
                                    Join Chat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            {{ $chats->links() }}
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Most Active Chats</h6>
                </div>
                <div class="card-body">
                    @if($popularChats->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($popularChats as $chat)
                            <a href="{{ route('chats.show', $chat) }}" class="list-group-item list-group-item-action border-0 px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $chat->name }}</h6>
                                        <div class="small text-muted">
                                            <span class="me-2">
                                                <i class="bi bi-people"></i> {{ $chat->participants_count }}
                                            </span>
                                            @if($chat->channel)
                                            <span class="badge bg-info">{{ $chat->channel->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="badge bg-success">{{ $chat->participants_count }} active</span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">No active chats yet</p>
                    @endif
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Chat Rules</h6>
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li class="mb-2">Be respectful and professional</li>
                        <li class="mb-2">No spamming or self-promotion</li>
                        <li class="mb-2">Keep discussions relevant</li>
                        <li class="mb-2">Private chats require invitation</li>
                        <li>Report inappropriate behavior</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
