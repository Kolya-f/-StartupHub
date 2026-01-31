<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'likeable_type' => 'required|string|in:App\Models\Article,App\Models\Startup,App\Models\Comment',
            'likeable_id' => 'required|integer',
        ]);

        $likeableClass = $request->likeable_type;
        $likeable = $likeableClass::findOrFail($request->likeable_id);

        $liked = $likeable->like();

        return response()->json([
            'liked' => $liked,
            'likes_count' => $likeable->likes_count,
        ]);
    }
}
