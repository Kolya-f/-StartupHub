@props(['likeable', 'bookmarkable' => null])

<div class="flex items-center space-x-4">
    <!-- Like Button -->
    <button class="flex items-center space-x-1 text-gray-600 hover:text-red-500 like-btn transition"
            data-likeable-type="{{ get_class($likeable) }}"
            data-likeable-id="{{ $likeable->id }}">
        <svg class="h-5 w-5" fill="{{ $likeable->isLikedBy() ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
        <span class="likes-count">{{ $likeable->likes_count }}</span>
    </button>

    <!-- Bookmark Button (if bookmarkable is provided) -->
    @if($bookmarkable)
        <button class="flex items-center space-x-1 text-gray-600 hover:text-indigo-500 bookmark-btn transition"
                data-bookmarkable-type="{{ get_class($bookmarkable) }}"
                data-bookmarkable-id="{{ $bookmarkable->id }}">
            <svg class="h-5 w-5" fill="{{ $bookmarkable->isBookmarkedBy() ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
            <span class="bookmarks-count">{{ $bookmarkable->bookmarks_count }}</span>
        </button>
    @endif
</div>

@push('scripts')
<script>
    // Like functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Like buttons
        document.querySelectorAll('.like-btn').forEach(button => {
            button.addEventListener('click', function() {
                const likeableType = this.dataset.likeableType;
                const likeableId = this.dataset.likeableId;
                
                fetch('{{ route("likes.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        likeable_type: likeableType,
                        likeable_id: likeableId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const icon = this.querySelector('svg');
                    const countSpan = this.querySelector('.likes-count');
                    
                    if (data.liked) {
                        icon.classList.add('text-red-500');
                        icon.setAttribute('fill', 'currentColor');
                    } else {
                        icon.classList.remove('text-red-500');
                        icon.setAttribute('fill', 'none');
                    }
                    
                    countSpan.textContent = data.likes_count;
                });
            });
        });
        
        // Bookmark buttons
        document.querySelectorAll('.bookmark-btn').forEach(button => {
            button.addEventListener('click', function() {
                const bookmarkableType = this.dataset.bookmarkableType;
                const bookmarkableId = this.dataset.bookmarkableId;
                
                fetch('{{ route("bookmarks.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        bookmarkable_type: bookmarkableType,
                        bookmarkable_id: bookmarkableId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const icon = this.querySelector('svg');
                    const countSpan = this.querySelector('.bookmarks-count');
                    
                    if (data.bookmarked) {
                        icon.classList.add('text-indigo-500');
                        icon.setAttribute('fill', 'currentColor');
                    } else {
                        icon.classList.remove('text-indigo-500');
                        icon.setAttribute('fill', 'none');
                    }
                    
                    countSpan.textContent = data.bookmarks_count;
                });
            });
        });
        
        // Edit comment functionality
        document.querySelectorAll('.edit-comment').forEach(button => {
            button.addEventListener('click', function() {
                const commentId = this.dataset.commentId;
                const contentDiv = document.querySelector('#comment-' + commentId + ' .comment-content');
                const editForm = document.querySelector('#edit-form-' + commentId);
                
                contentDiv.classList.add('hidden');
                editForm.classList.remove('hidden');
            });
        });
        
        // Cancel edit
        document.querySelectorAll('.cancel-edit').forEach(button => {
            button.addEventListener('click', function() {
                const commentId = this.dataset.commentId;
                const contentDiv = document.querySelector('#comment-' + commentId + ' .comment-content');
                const editForm = document.querySelector('#edit-form-' + commentId);
                
                contentDiv.classList.remove('hidden');
                editForm.classList.add('hidden');
            });
        });
    });
</script>
@endpush
