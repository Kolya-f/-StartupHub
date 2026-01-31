<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StartupController extends Controller
{
    public function index()
    {
        $startups = Startup::latest()->paginate(12);
        return view('startups.index', compact('startups'));
    }

    public function create()
    {
        return view('startups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'website' => 'nullable|url',
            'stage' => 'required|in:idea,mvp,growth,scaling',
            'industry' => 'nullable|string',
            'location' => 'nullable|string',
            'team_size' => 'nullable|integer|min:1',
            'funding_amount' => 'nullable|numeric|min:0',
            'funding_round' => 'nullable|in:pre-seed,seed,series-a,series-b,series-c',
        ]);

        $validated['user_id'] = auth()->id();
        
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        
        while (Startup::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        
        $validated['slug'] = $slug;
        
        if (auth()->user()->email === 'admin@startups.com') {
            $validated['is_verified'] = true;
            $validated['is_featured'] = true;
        }

        Startup::create($validated);

        return redirect()->route('startups.public.index')->with('success', 'Startup created successfully!');
    }

    public function show(Startup $startup)
    {
        return view('startups.show', compact('startup'));
    }

    public function edit(Startup $startup)
    {
        if (auth()->id() !== $startup->user_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('startups.edit', compact('startup'));
    }

    public function update(Request $request, Startup $startup)
    {
        if (auth()->id() !== $startup->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'website' => 'nullable|url',
            'stage' => 'required|in:idea,mvp,growth,scaling',
            'industry' => 'nullable|string',
            'location' => 'nullable|string',
            'team_size' => 'nullable|integer|min:1',
            'funding_amount' => 'nullable|numeric|min:0',
            'funding_round' => 'nullable|in:pre-seed,seed,series-a,series-b,series-c',
        ]);

        // ОТЛАДКА: Добавим логирование
        \Log::info('Updating startup', [
            'startup_id' => $startup->id,
            'user_id' => auth()->id(),
            'data' => $validated
        ]);

        if ($request->name !== $startup->name) {
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $counter = 1;
            
            while (Startup::where('slug', $slug)->where('id', '!=', $startup->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            
            $validated['slug'] = $slug;
        }

        // ОБНОВЛЯЕМ, а не удаляем!
        $startup->update($validated);

        return redirect()->route('startups.public.show', $startup)->with('success', 'Startup updated successfully!');
    }

    public function destroy(Startup $startup)
    {
        if (auth()->id() !== $startup->user_id) {
            abort(403, 'Unauthorized action.');
        }
        
        \Log::info('Deleting startup', [
            'startup_id' => $startup->id,
            'user_id' => auth()->id()
        ]);
        
        $startup->delete();
        return redirect()->route('startups.public.index')->with('success', 'Startup deleted successfully!');
    }
}
