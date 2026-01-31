@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <!-- Discussion Header -->
            <div class="card mb-4">
                <div class="card-body">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forum</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('forum.channel', $discussion->channel) }}">{{ $discussion->channel->name }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Discussion</li>
                        </ol>
                    </nav>
                    
                    <h1 class="h3 mb-3">{{ $discussion->title }}</h1>
                    
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $discussion->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($discussion->user->name) }}" 
                             class="rounded-circle me-2" width="32" height="32" alt="{{ $discussion->user->name }}">
                        <div>
                            <div class="small">
                                <strong>{{ $discussion->user->name }}</strong> • 
                                <span class="text-muted">{{ $discussion->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="small text-muted">
                                in <span class="badge bg-info">{{ $discussion->channel->name }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Discussion Content -->
                    <div class="discussion-content mb-4 pb-4 border-bottom">
                        {!! nl2br(e($discussion->content)) !!}
                    </div>
                    
                    <!-- Discussion Stats -->
                    <div class="d-flex justify-content-between small text-muted">
                        <div>
                            <i class="bi bi-chat"></i> {{ $discussion->replies->count() }} replies •
                            <i class="bi bi-eye"></i> {{ $discussion->views }} views
                        </div>
                        @if($discussion->bestReply)
                            <div class="text-success">
                                <i class="bi bi-check-circle"></i> Best reply selected
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Replies (Chat-like) -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Replies ({{ $discussion->replies->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    @if($discussion->replies->count() > 0)
                        <div class="replies-list">
                            @foreach($replies as $reply)
                            <div class="reply-item p-4 border-bottom {{ $reply->is_best ? 'bg-light-warning' : '' }}" 
                                 id="reply-{{ $reply->id }}">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $reply->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($reply->user->name) }}" 
                                             class="rounded-circle" width="40" height="40" alt="{{ $reply->user->name }}">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>{{ $reply->user->name }}</strong>
                                                <small class="text-muted ms-2">{{ $reply->created_at->diffForHumans() }}</small>
                                                @if($reply->is_best)
                                                    <span class="badge bg-success ms-2"><i class="bi bi-check-circle"></i> Best Reply</span>
                                                @endif
                                            </div>
                                            @if(auth()->id() === $discussion->user_id && !$discussion->best_reply_id)
                                                <form action="{{ route('forum.mark-best', $reply) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-check-circle"></i> Mark as Best
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                        <div class="reply-content mt-2">
                                            {!! nl2br(e($reply->content)) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        {{ $replies->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-chat-text display-1 text-muted"></i>
                            <p class="text-muted mt-3">No replies yet. Be the first to reply!</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Reply Form -->
            @auth
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Add Reply</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('forum.reply', $discussion) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="5" 
                                      placeholder="Type your reply here..." 
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">You can use Markdown formatting</small>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Post Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-info">
                <p class="mb-0">
                    <i class="bi bi-info-circle"></i> Please <a href="{{ route('login') }}">login</a> or <a href="{{ route('register') }}">register</a> to reply.
                </p>
            </div>
            @endauth
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Discussion Info</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Channel</small>
                        <strong>{{ $discussion->channel->name }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Started</small>
                        <strong>{{ $discussion->created_at->format('M d, Y') }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Last Reply</small>
                        <strong>{{ $discussion->last_reply_at ? $discussion->last_reply_at->diffForHumans() : 'No replies yet' }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">Views</small>
                        <strong>{{ $discussion->views }}</strong>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Channel Info</h6>
                </div>
                <div class="card-body">
                    <p class="small">{{ $discussion->channel->description ?? 'General discussion channel' }}</p>
                    <a href="{{ route('forum.channel', $discussion->channel) }}" class="btn btn-sm btn-outline-primary">
                        View All Discussions in {{ $discussion->channel->name }}
                    </a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Related Discussions</h6>
                </div>
                <div class="card-body">
                    @php
                        $related = \App\Models\Discussion::where('channel_id', $discussion->channel_id)
                            ->where('id', '!=', $discussion->id)
                            ->limit(5)
                            ->get();
                    @endphp
                    @if($related->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($related as $rel)
                            <a href="{{ route('forum.show', $rel) }}" class="list-group-item list-group-item-action border-0 px-0 py-2">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1 small">{{ Str::limit($rel->title, 40) }}</h6>
                                    <small class="text-muted">{{ $rel->replies->count() }} replies</small>
                                </div>
                                <small class="text-muted">{{ $rel->created_at->diffForHumans() }}</small>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">No other discussions in this channel</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
