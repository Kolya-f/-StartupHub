@extends('layouts.app')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forum</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $channel->name }}</li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">{{ $channel->name }}</h1>
                    <p class="text-muted mb-0">{{ $channel->description ?? 'Discuss topics here' }}</p>
                </div>
                @auth
                <a href="{{ route('forum.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> New Discussion
                </a>
                @endauth
            </div>
            
            <div class="card">
                <div class="card-body p-0">
                    @if($discussions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($discussions as $discussion)
                            <div class="list-group-item border-0 p-4">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $discussion->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($discussion->user->name) }}" 
                                             class="rounded-circle" width="40" height="40" alt="{{ $discussion->user->name }}">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="mb-1">
                                            <a href="{{ route('forum.show', $discussion) }}" class="text-decoration-none">
                                                {{ $discussion->title }}
                                            </a>
                                        </h5>
                                        <p class="small text-muted mb-2">
                                            Started by {{ $discussion->user->name }} • 
                                            {{ $discussion->created_at->diffForHumans() }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="small text-muted">
                                                <span class="me-3"><i class="bi bi-chat"></i> {{ $discussion->replies->count() }} replies</span>
                                                <span><i class="bi bi-eye"></i> {{ $discussion->views }} views</span>
                                            </div>
                                            @if($discussion->last_reply_at)
                                                <small class="text-muted">
                                                    Last reply {{ $discussion->last_reply_at->diffForHumans() }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="p-3">
                            {{ $discussions->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-chat-square-text display-1 text-muted"></i>
                            <h4 class="mt-3">No discussions yet</h4>
                            <p class="text-muted mb-4">Be the first to start a discussion in this channel!</p>
                            @auth
                            <a href="{{ route('forum.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Start First Discussion
                            </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Channel Info</h6>
                </div>
                <div class="card-body">
                    <p class="small">{{ $channel->description ?? 'General discussion channel' }}</p>
                    <div class="small text-muted">
                        <div class="mb-2">
                            <i class="bi bi-chat-text"></i> {{ $discussions->total() }} discussions
                        </div>
                        <div>
                            <i class="bi bi-clock"></i> 
                            @if($discussions->count() > 0)
                                Last discussion {{ $discussions->first()->created_at->diffForHumans() }}
                            @else
                                No discussions yet
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Active Users</h6>
                </div>
                <div class="card-body">
                    @php
                        // Получаем уникальных пользователей, которые создали обсуждения в этом канале
                        $activeUsers = \App\Models\User::whereHas('discussions', function($q) use ($channel) {
                            $q->where('channel_id', $channel->id);
                        })->limit(10)->get();
                    @endphp
                    
                    @if($activeUsers->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($activeUsers as $user)
                            <div class="list-group-item border-0 px-0 py-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" 
                                         class="rounded-circle me-2" width="32" height="32" alt="{{ $user->name }}">
                                    <div class="flex-grow-1">
                                        <div class="small">{{ $user->name }}</div>
                                        <div class="extra-small text-muted">
                                            {{ $user->discussions()->where('channel_id', $channel->id)->count() }} discussions
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">No active users yet</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
