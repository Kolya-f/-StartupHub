<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->back();
        }

        $startups = Startup::where('name', 'like', "%{$query}%")
            ->orWhere('tagline', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('industry', 'like', "%{$query}%")
            ->paginate(10);

        $articles = Article::where('title', 'like', "%{$query}%")
            ->orWhere('excerpt', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->paginate(10);

        return view('search.results', compact('startups', 'articles', 'query'));
    }
}
