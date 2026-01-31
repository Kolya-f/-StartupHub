@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto text-center">
            <div class="mb-4">
                <i class="bi bi-chat-square-text-fill display-1 text-primary"></i>
            </div>
            <h1 class="display-5 fw-bold mb-3 gradient-text">Community Forum</h1>
            <p class="lead text-muted mb-4 max-w-2xl mx-auto">
                Connect with fellow entrepreneurs, share insights, ask questions, and grow together in our vibrant community.
            </p>
            <div class="d-flex gap-3 justify-content-center">
                @auth
                <a href="{{ route('forum.create') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i> Start New Discussion
                </a>
                <a href="#recent-discussions" class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                    <i class="bi bi-chat-left-text me-2"></i> Browse Discussions
                </a>
                @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Join Discussion
                </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-5">
        <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-4 text-center">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-primary bg-opacity-10">
                                <div class="display-4 fw-bold text-primary mb-2">{{ $discussions->total() ?? 0 }}</div>
                                <div class="text-muted">Active Discussions</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-success bg-opacity-10">
                                <div class="display-4 fw-bold text-success mb-2">{{ \App\Models\Reply::count() ?? 0 }}</div>
                                <div class="text-muted">Total Replies</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-info bg-opacity-10">
                                <div class="display-4 fw-bold text-info mb-2">{{ \App\Models\User::count() ?? 0 }}</div>
                                <div class="text-muted">Community Members</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Channels Section -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4">
                    <h3 class="h5 mb-0 d-flex align-items-center">
                        <i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>
                        Explore Channels
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($channels as $channel)
                        <a href="{{ route('forum.channel', $channel) }}" 
                           class="list-group-item list-group-item-action border-0 py-3 px-4 hover-scale">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="channel-icon me-3">
                                        <i class="bi bi-hash text-primary fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-semibold">{{ $channel->name }}</h6>
                                        <p class="small text-muted mb-0">{{ $channel->description ?? 'Discuss topics here' }}</p>
                                    </div>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">
                                    {{ $channel->discussions->count() ?? 0 }}
                                </span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 text-center">
                    <a href="#" class="text-primary text-decoration-none small">
                        <i class="bi bi-plus-circle me-1"></i> View all channels
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4">
                    <h3 class="h5 mb-0 d-flex align-items-center">
                        <i class="bi bi-graph-up text-success me-2"></i>
                        Forum Activity
                    </h3>
                </div>
                <div class="card-body">
                    @php
                        $popularDiscussions = \App\Models\Discussion::with('user')
                            ->withCount('replies')
                            ->orderBy('views', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp
                    
                    @if($popularDiscussions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($popularDiscussions as $discussion)
                            <a href="{{ route('forum.show', $discussion) }}" 
                               class="list-group-item list-group-item-action border-0 px-0 py-3">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <img src="{{ $discussion->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($discussion->user->name) }}" 
                                             class="rounded-circle" width="36" height="36" alt="{{ $discussion->user->name }}">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small fw-semibold">{{ Str::limit($discussion->title, 50) }}</h6>
                                        <div class="d-flex align-items-center small text-muted">
                                            <span class="me-2">{{ $discussion->user->name }}</span>
                                            <span class="dot-separator">•</span>
                                            <span class="ms-2">{{ $discussion->views }} views</span>
                                        </div>
                                    </div>
                                    <span class="badge bg-light text-muted ms-2">
                                        <i class="bi bi-chat me-1"></i>{{ $discussion->replies_count }}
                                    </span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-activity text-muted display-6"></i>
                            <p class="text-muted mt-3 mb-0">No activity yet</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Community Guidelines -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-4">
                    <h3 class="h5 mb-0 d-flex align-items-center">
                        <i class="bi bi-shield-check text-warning me-2"></i>
                        Community Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-heart-fill text-danger fs-5"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 small fw-semibold">Be Respectful</h6>
                            <p class="small text-muted mb-0">Treat all members with respect and kindness</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-lightbulb-fill text-info fs-5"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 small fw-semibold">Share Knowledge</h6>
                            <p class="small text-muted mb-0">Help others by sharing your experiences</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="bi bi-flag-fill text-success fs-5"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 small fw-semibold">Stay Professional</h6>
                            <p class="small text-muted mb-0">Keep discussions professional and constructive</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Discussions -->
        <div class="col-lg-8" id="recent-discussions">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="h5 mb-0 d-flex align-items-center">
                            <i class="bi bi-chat-left-text-fill text-primary me-2"></i>
                            Recent Discussions
                        </h3>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary active">Latest</button>
                            <button type="button" class="btn btn-sm btn-outline-primary">Popular</button>
                            <button type="button" class="btn btn-sm btn-outline-primary">Unanswered</button>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    @if($discussions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($discussions as $discussion)
                            <div class="list-group-item border-0 p-4 hover-lift">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="position-relative">
                                            <img src="{{ $discussion->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($discussion->user->name) }}" 
                                                 class="rounded-circle border border-3 border-primary border-opacity-10" 
                                                 width="48" height="48" 
                                                 alt="{{ $discussion->user->name }}">
                                            @if($discussion->replies_count == 0)
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">
                                                New
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h5 class="mb-1">
                                                    <a href="{{ route('forum.show', $discussion) }}" 
                                                       class="text-decoration-none text-dark hover-primary">
                                                        {{ $discussion->title }}
                                                    </a>
                                                </h5>
                                                <div class="d-flex align-items-center small text-muted mb-2">
                                                    <span class="me-2">
                                                        <i class="bi bi-person-circle me-1"></i>
                                                        {{ $discussion->user->name }}
                                                    </span>
                                                    <span class="dot-separator">•</span>
                                                    <span class="mx-2">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $discussion->created_at->diffForHumans() }}
                                                    </span>
                                                    <span class="dot-separator">•</span>
                                                    <span class="ms-2">
                                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1">
                                                            {{ $discussion->channel->name }}
                                                        </span>
                                                    </span>
                                                </div>
                                            </div>
                                            @if($discussion->best_reply_id)
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill">
                                                <i class="bi bi-check-circle me-1"></i>Answered
                                            </span>
                                            @endif
                                        </div>
                                        
                                        <p class="text-muted mb-3">
                                            {{ Str::limit(strip_tags($discussion->content), 150) }}
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex gap-3">
                                                <span class="text-muted small">
                                                    <i class="bi bi-chat me-1"></i>
                                                    {{ $discussion->replies_count ?? 0 }} replies
                                                </span>
                                                <span class="text-muted small">
                                                    <i class="bi bi-eye me-1"></i>
                                                    {{ $discussion->views ?? 0 }} views
                                                </span>
                                                <span class="text-muted small">
                                                    <i class="bi bi-heart me-1"></i>
                                                    0 likes
                                                </span>
                                            </div>
                                            <a href="{{ route('forum.show', $discussion) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                Join Discussion
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="card-footer bg-white border-0 py-4">
                            <nav aria-label="Forum navigation">
                                {{ $discussions->links() }}
                            </nav>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="bi bi-chat-square-text display-1 text-muted opacity-50"></i>
                            </div>
                            <h4 class="text-muted mb-3">No discussions yet</h4>
                            <p class="text-muted mb-4">Be the first to start a conversation!</p>
                            @auth
                            <a href="{{ route('forum.create') }}" class="btn btn-primary btn-lg rounded-pill px-4">
                                <i class="bi bi-plus-circle me-2"></i> Create First Discussion
                            </a>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Sign in to Start
                            </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>

            <!-- CTA Banner -->
            <div class="card border-0 shadow-sm mt-4 bg-gradient-primary text-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="h4 mb-2">Ready to share your startup story?</h3>
                            <p class="mb-0 opacity-75">Join thousands of entrepreneurs who are already learning and growing together.</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            @auth
                            <a href="{{ route('forum.create') }}" class="btn btn-light btn-lg rounded-pill px-4">
                                Share Your Story
                            </a>
                            @else
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-4">
                                Join Community
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hover-scale {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-scale:hover {
    transform: translateY(-2px);
    background-color: rgba(var(--bs-primary-rgb), 0.05);
}

.hover-lift {
    transition: transform 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    z-index: 1;
}

.hover-primary:hover {
    color: var(--bs-primary) !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.channel-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--bs-primary-rgb), 0.1);
    border-radius: 10px;
}

.dot-separator {
    color: #dee2e6;
    margin: 0 0.5rem;
}

.max-w-2xl {
    max-width: 42rem;
}

.border-primary {
    border-color: var(--bs-primary) !important;
}
</style>
@endsection
