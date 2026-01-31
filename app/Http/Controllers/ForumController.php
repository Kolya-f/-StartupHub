<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\Discussion;
use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForumController extends Controller
{
    public function index()
    {
        $channels = Channel::where('is_active', true)->orderBy('order')->get();
        $discussions = Discussion::with(['user', 'channel'])
            ->withCount('replies')
            ->latest()
            ->paginate(20);
        
        return view('forum.index', compact('channels', 'discussions'));
    }

    public function channel(Channel $channel)
    {
        $discussions = $channel->discussions()
            ->with(['user', 'channel'])
            ->withCount('replies')
            ->latest()
            ->paginate(20);
        
        return view('forum.channel', compact('channel', 'discussions'));
    }

    public function show(Discussion $discussion)
    {
        $discussion->increment('views');
        
        $replies = $discussion->replies()
            ->with('user')
            ->latest()
            ->paginate(20);
        
        return view('forum.show', compact('discussion', 'replies'));
    }

    public function create()
    {
        $channels = Channel::where('is_active', true)->orderBy('order')->get();
        
        return view('forum.create', compact('channels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'channel_id' => 'required|exists:channels,id',
            'content' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($request->title) . '-' . Str::random(6);
        
        Discussion::create($validated);

        return redirect()->route('forum.index')->with('success', 'Discussion created successfully!');
    }

    public function reply(Request $request, Discussion $discussion)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['discussion_id'] = $discussion->id;
        
        Reply::create($validated);

        $discussion->increment('replies_count');
        $discussion->update(['last_reply_at' => now()]);

        return redirect()->route('forum.show', $discussion)->with('success', 'Reply added successfully!');
    }

    public function markAsBest(Reply $reply)
    {
        if (auth()->id() !== $reply->discussion->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $reply->discussion->replies()->update(['is_best' => false]);
        
        $reply->update(['is_best' => true]);
        
        $reply->discussion->update(['best_reply_id' => $reply->id]);

        return back()->with('success', 'Marked as best reply!');
    }
}
