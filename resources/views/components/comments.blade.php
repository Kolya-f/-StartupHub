<div class="mt-8" id="comments">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Comments ({{ $commentable->comments->count() }})</h3>
    
    @auth
        <form action="{{ route('comments.store') }}" method="POST" class="mb-6">
            @csrf
            <input type="hidden" name="commentable_type" value="{{ get_class($commentable) }}">
            <input type="hidden" name="commentable_id" value="{{ $commentable->id }}">
            <div>
                <label for="content" class="sr-only">Your comment</label>
                <textarea id="content" name="content" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                          placeholder="Write a comment..."></textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mt-3">
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Post Comment
                </button>
            </div>
        </form>
    @else
        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <p class="text-sm text-gray-600">
                Please <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-900">log in</a> to leave a comment.
            </p>
        </div>
    @endauth

    <div class="space-y-6">
        @foreach($commentable->comments->whereNull('parent_id') as $comment)
            @include('components.comment', ['comment' => $comment])
        @endforeach
    </div>
</div>

@push('scripts')
<script>
    // Reply functionality
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.reply-btn').forEach(button => {
            button.addEventListener('click', function() {
                const commentId = this.dataset.commentId;
                const form = document.getElementById('reply-form-' + commentId);
                form.classList.toggle('hidden');
            });
        });
    });
</script>
@endpush
