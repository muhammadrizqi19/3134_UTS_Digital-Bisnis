<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Partner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $categories = Category::latest()->get();
        $partners = Partner::latest()->get();

        return view('welcome', compact('categories', 'partners'));
    }
}
