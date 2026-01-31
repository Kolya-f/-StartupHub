<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Startup;
use App\Models\User;
use App\Models\Discussion;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'articles' => Article::count(),
            'published_articles' => Article::where('is_published', true)->orWhere('status', 'published')->count(),
            'startups' => Startup::count(),
            'featured_articles' => Article::where('is_featured', true)->count(),
            'users' => User::count(),
            'discussions' => Discussion::count(),
        ];

        $recentArticles = Article::with('category')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard', compact('stats', 'recentArticles'));
    }
}
