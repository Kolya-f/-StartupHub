<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FundingController extends Controller
{
    /**
     * Display the funding index page.
     */
    public function index()
    {
        return view('funding.index');
    }

    /**
     * Display the investor matching page.
     */
    public function investorMatching()
    {
        return view('funding.investor-matching');
    }

    /**
     * Display the investor database page.
     */
    public function investorDatabase()
    {
        return view('funding.investor-database');
    }

    /**
     * Display the funding resources page.
     */
    public function resources()
    {
        return view('funding.resources');
    }

    /**
     * Display the answers page.
     */
    public function answers()
    {
        return view('funding.answers');
    }
}
