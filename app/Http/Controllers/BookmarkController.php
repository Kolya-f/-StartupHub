<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'bookmarkable_type' => 'required|string|in:App\Models\Article,App\Models\Startup',
            'bookmarkable_id' => 'required|integer',
        ]);

        $bookmarkableClass = $request->bookmarkable_type;
        $bookmarkable = $bookmarkableClass::findOrFail($request->bookmarkable_id);

        $bookmarked = $bookmarkable->bookmark();

        return response()->json([
            'bookmarked' => $bookmarked,
            'bookmarks_count' => $bookmarkable->bookmarks_count,
        ]);
    }
}
