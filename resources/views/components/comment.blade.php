<div class="flex" id="comment-{{ $comment->id }}">
    <div class="flex-shrink-0 mr-3">
        @if($comment->user->avatar)
            <img class="h-8 w-8 rounded-full" src="{{ asset('storage/' . $comment->user->avatar) }}" alt="{{ $comment->user->name }}">
        @else
            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                <span class="text-sm font-medium text-gray-600">{{ substr($comment->user->name, 0, 1) }}</span>
            </div>
        @endif
    </div>
    <div class="flex-1">
        <div class="bg-gray-50 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-medium text-gray-900">{{ $comment->user->name }}</h4>
                    <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
                @auth
                    <div class="flex items-center space-x-2">
                        @if(auth()->id() === $comment->user_id)
                            <button class="text-xs text-gray-500 hover:text-gray-700 edit-comment" data-comment-id="{{ $comment->id }}">Edit</button>
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        @endif
                        <button class="text-xs text-gray-500 hover:text-gray-700 reply-btn" data-comment-id="{{ $comment->id }}">Reply</button>
                    </div>
                @endauth
            </div>
            <div class="mt-2 text-sm text-gray-700 comment-content">
                {{ $comment->content }}
            </div>
            
            <!-- Edit Form (hidden by default) -->
            @if(auth()->id() === $comment->user_id)
                <form action="{{ route('comments.update', $comment) }}" method="POST" class="mt-2 hidden edit-form" id="edit-form-{{ $comment->id }}">
                    @csrf
                    @method('PUT')
                    <textarea name="content" rows="2" class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm">{{ $comment->content }}</textarea>
                    <div class="mt-2 flex space-x-2">
                        <button type="submit" class="text-xs px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
                        <button type="button" class="text-xs px-3 py-1 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 cancel-edit" data-comment-id="{{ $comment->id }}">Cancel</button>
                    </div>
                </form>
            @endif
            
            <!-- Reply Form (hidden by default) -->
            @auth
                <form action="{{ route('comments.store') }}" method="POST" class="mt-2 hidden" id="reply-form-{{ $comment->id }}">
                    @csrf
                    <input type="hidden" name="commentable_type" value="{{ get_class($commentable) }}">
                    <input type="hidden" name="commentable_id" value="{{ $commentable->id }}">
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <textarea name="content" rows="2" class="w-full px-2 py-1 border border-gray-300 rounded-md text-sm" placeholder="Write a reply..."></textarea>
                    <div class="mt-2">
                        <button type="submit" class="text-xs px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Reply</button>
                    </div>
                </form>
            @endauth

            <!-- Likes -->
            <div class="mt-2 flex items-center">
                <button class="text-xs text-gray-500 hover:text-red-500 like-btn" 
                        data-likeable-type="App\Models\Comment" 
                        data-likeable-id="{{ $comment->id }}">
                    <span class="likes-count">{{ $comment->likes_count }}</span> likes
                </button>
            </div>
        </div>

        <!-- Replies -->
        @if($comment->replies->count() > 0)
            <div class="ml-8 mt-4 space-y-4">
                @foreach($comment->replies as $reply)
                    @include('components.comment', ['comment' => $reply])
                @endforeach
            </div>
        @endif
    </div>
</div>
