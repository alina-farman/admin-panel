<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
     public function index()
    {
        $portfolios = Portfolio::with('category')->get();
        return view('admin.pages.portfolio.index', compact('portfolios'));
    }
    public function create()
    {
        $categories = PortfolioCategory::all();
        return view('admin.pages.portfolio.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'img' => 'required',
            'description' => 'required',
            'category_id' => 'required',
        ]);
        $imageName = null;
        if ($request->hasFile('img')) {
            $imageName = time() . '.' . $request->img->extension();
            $request->img->move(public_path('images'), $imageName);
        }
        $portfolio = Portfolio::create([
            'img' => $imageName,
            'description' => $request->description,
            'category_id' => $request->category_id,
        ]);
        return redirect()->route('admin.portfolio.index')->with('success', 'Created');
    }
    public function edit($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $categories = PortfolioCategory::all();

        return view('admin.pages.portfolio.edit', compact('portfolio','categories'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'img' => 'required',
            'description' => 'required',
            'category_id' => 'required',

        ]);
        $imageName = null;
        if ($request->hasFile('img')) {
            $imageName = time() . '.' . $request->img->extension();
            $request->img->move(public_path('images'), $imageName);
        }
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->update([
            'img' => $imageName,
            'description' => $request->description,
            'category_id' => $request->category_id,
        ]);
        return redirect()->route('admin.portfolio.index')->with('success', 'Updated');
    }
    public function delete($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->delete($id);

        return redirect()->route('admin.portfolio.index')->with('success', 'Deleted');
    }
}

