<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function verifyStartup(Startup $startup)
    {
        // Проверяем, что пользователь - администратор
        if (auth()->user()->email !== 'admin@startups.com') {
            abort(403, 'Unauthorized action.');
        }

        $startup->update(['is_verified' => true]);

        return back()->with('success', 'Startup verified successfully!');
    }

    public function unverifyStartup(Startup $startup)
    {
        if (auth()->user()->email !== 'admin@startups.com') {
            abort(403, 'Unauthorized action.');
        }

        $startup->update(['is_verified' => false]);

        return back()->with('success', 'Startup unverified!');
    }

    public function featureStartup(Startup $startup)
    {
        if (auth()->user()->email !== 'admin@startups.com') {
            abort(403, 'Unauthorized action.');
        }

        $startup->update(['is_featured' => true]);

        return back()->with('success', 'Startup featured successfully!');
    }

    public function unfeatureStartup(Startup $startup)
    {
        if (auth()->user()->email !== 'admin@startups.com') {
            abort(403, 'Unauthorized action.');
        }

        $startup->update(['is_featured' => false]);

        return back()->with('success', 'Startup removed from featured!');
    }

    public function adminPanel()
    {
        if (auth()->user()->email !== 'admin@startups.com') {
            abort(403, 'Unauthorized action.');
        }

        $startups = Startup::latest()->paginate(20);
        $pendingStartups = Startup::where('is_verified', false)->count();

        return view('admin.panel', compact('startups', 'pendingStartups'));
    }
}
