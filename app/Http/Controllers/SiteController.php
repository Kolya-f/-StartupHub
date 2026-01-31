<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function sitemap()
    {
        return view('sitemap');
    }

    public function tour()
    {
        return view('tour.index');
    }

    public function about()
    {
        return view('about');
    }

    public function accelerator()
    {
        return view('accelerator');
    }

    public function investorMatching()
    {
        return view('investor-matching');
    }

    public function investorDatabase()
    {
        return view('investor-database');
    }

    public function fundingResources()
    {
        return view('funding-resources');
    }

    public function perks()
    {
        return view('perks');
    }

    public function perksPartners()
    {
        return view('perks.partners');
    }

    public function answers()
    {
        return view('answers.index');
    }

    public function unlock()
    {
        return view('unlock');
    }

    public function events()
    {
        return view('events.index');
    }

    public function workshops()
    {
        return view('workshops');
    }

    public function groupMeetings()
    {
        return view('group-meetings');
    }

    public function getStarted()
    {
        return view('get-started');
    }
}
