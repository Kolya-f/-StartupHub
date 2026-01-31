<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MembersController extends Controller
{
    /**
     * Display the members index page.
     */
    public function index()
    {
        return view('members.index');
    }

    /**
     * Display the member matching page.
     */
    public function matching()
    {
        return view('members.matching');
    }

    /**
     * Display the founder directory.
     */
    public function directory()
    {
        return view('members.directory');
    }

    /**
     * Display the experts page.
     */
    public function experts()
    {
        return view('members.experts');
    }

    /**
     * Display the saved matches page.
     */
    public function savedMatches()
    {
        return view('members.saved-matches');
    }

    /**
     * Display the perks page.
     */
    public function perks()
    {
        return view('perks');
    }
}
