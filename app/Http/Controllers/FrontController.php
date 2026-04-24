<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;

class FrontController extends Controller
{
    public function home()
{
    $services = Service::all();
    $deal = Deal::latest()->first();
    $portfolios = Portfolio::with('category')->get();
    // $portfolios = Portfolio::all();
    $categories = PortfolioCategory::all();

    return view('user.pages.index', compact('services', 'deal','portfolios','categories'));
}

    public function event()
    {
        $deal = Deal::latest()->get();
        return view('user.pages.events', compact('deal'));
    }

    public function service()
    {
        $services = Service::latest()->get();
        return view('user.pages.services', compact('services'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::with('category')->latest()->get();
        return view('user.pages.portfolio', compact('portfolios'));
    }
    public function categories()
    {
        $categories = PortfolioCategory::latest()->get();
        return view('user.pages.portfolio-categories', compact('categories'));
    }
}
