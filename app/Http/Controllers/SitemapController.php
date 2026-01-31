<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        return response()->view('sitemap.index')
            ->header('Content-Type', 'application/xml');
    }

    public function articles()
    {
        $articles = Article::with('category')
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->view('sitemap.articles', compact('articles'))
            ->header('Content-Type', 'application/xml');
    }

    public function categories()
    {
        $categories = Category::all();
        return response()->view('sitemap.categories', compact('categories'))
            ->header('Content-Type', 'application/xml');
    }

    public function startups()
    {
        $startups = Startup::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->view('sitemap.startups', compact('startups'))
            ->header('Content-Type', 'application/xml');
    }

    public function authors()
    {
        $authors = User::whereHas('articles')
            ->orWhereHas('startups')
            ->get();
            
        return response()->view('sitemap.authors', compact('authors'))
            ->header('Content-Type', 'application/xml');
    }

    public function pages()
    {
        $pages = [
            ['url' => route('home'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('about'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('articles.public.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('startups.public.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('courses.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('videos.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('podcasts.index'), 'lastmod' =>format('Y-m-d')],
            ['url' => route('founder-interviews.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('playbooks.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('forum.index'), 'lastmod' => now()->format('Y-m-d')],
            ['url' => route('chats.index'), 'lastmod' => now()->format('Y-m-d')],
        ];
        
        return response()->view('sitemap.pages', compact('pages'))
            ->header('Content-Type', 'application/xml');
    }

    public function education()
    {
        $pages = [
            route('courses.index'),
            route('videos.index'),
            route('podcasts.index'),
            route('founder-interviews.index'),
            route('playbooks.index'),
        ];
        
        return response()->view('sitemap.education', compact('pages'))
            ->header('Content-Type', 'application/xml');
    }
}
