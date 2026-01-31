<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FounderInterviewController extends Controller
{
    public function index()
    {
        return view('founder-interviews.index');
    }

    public function show($slug)
    {
        return view('founder-interviews.show', ['slug' => $slug]);
    }
}
