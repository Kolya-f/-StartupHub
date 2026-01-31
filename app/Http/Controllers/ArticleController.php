<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\ArticleSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // ========== ПУБЛІЧНІ МЕТОДИ ==========
    
    /**
     * Публічний список статей
     */
    public function index()
    {
        $featuredArticles = Article::with('category', 'user')
            ->featured()
            ->limit(4)
            ->get();

        $categories = Category::with(['articles' => function($query) {
            $query->published()
                  ->orderBy('published_at', 'desc')
                  ->limit(10);
        }])->whereHas('articles', function($query) {
            $query->published();
        })->get();

        return view('articles.index', compact('featuredArticles', 'categories'));
    }

    /**
     * Публічна сторінка статті
     */
    public function show($slug)
    {
        $article = Article::with(['category', 'user', 'slides' => function($query) {
            $query->orderBy('order', 'asc');
        }])
        ->where('slug', $slug)
        ->published()
        ->firstOrFail();

        $article->incrementViews();

        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->published()
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }

    /**
     * Статті по категорії
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = Article::with('user')
            ->byCategory($slug)
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('articles.category', compact('category', 'articles'));
    }

    // ========== АДМІН МЕТОДИ ==========
    
    /**
     * Адмін: список статей
     */
    public function adminIndex()
    {
        $articles = Article::with('category', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Адмін: форма створення
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.articles.create', compact('categories'));
    }

    /**
     * Адмін: збереження
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'featured_image' => 'nullable|image|max:2048',
            'hero_image' => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'author_name' => 'required|string|max:255',
            'author_role' => 'nullable|string|max:255',
            'author_photo' => 'nullable|image|max:1024',
            'reading_time' => 'nullable|integer|min:1',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        $validated['user_id'] = auth()->id();
        $validated['status'] = $request->has('publish') ? Article::STATUS_PUBLISHED : Article::STATUS_DRAFT;
        $validated['is_published'] = $request->has('publish');

        $article = Article::create($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article created successfully!');
    }

    /**
     * Адмін: форма редагування
     */
    public function edit(Article $article)
    {
        $categories = Category::all();
        $article->load('slides');
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    /**
     * Адмін: оновлення
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'featured_image' => 'nullable|image|max:2048',
            'hero_image' => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'author_name' => 'required|string|max:255',
            'author_role' => 'nullable|string|max:255',
            'author_photo' => 'nullable|image|max:1024',
            'reading_time' => 'nullable|integer|min:1',
            'published_at' => 'nullable|date',
        ]);

        if ($article->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $validated['status'] = $request->has('publish') ? Article::STATUS_PUBLISHED : Article::STATUS_DRAFT;
        $validated['is_published'] = $request->has('publish');

        $article->update($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article updated successfully!');
    }

    /**
     * Адмін: видалення
     */
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')
            ->with('success', 'Article deleted successfully!');
    }
}
