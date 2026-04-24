<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PortfolioCategory;
use Illuminate\Support\Facades\Event;

class PortfolioCategoryController extends Controller
{
    public function index()
    {
        $categories = PortfolioCategory::latest()->get();
        return view('admin.pages.portfolio_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.pages.portfolio_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        PortfolioCategory::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.portfolio-categories.index')->with('success','Category created successfully');
    }

    public function edit(Request $request, $id)
    {
        $category = PortfolioCategory::findOrFail($id);
        return view('admin.pages.portfolio_categories.edit', compact('category'));    
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'name' =>'required|string|max:255',   
         ]);

        $category = PortfolioCategory::findOrFail($id);
       $category->update([
        'name' => $request->name,
       ]); 

       return redirect()->route('admin.portfolio-categories.index')->with('success','Category updated successfully'); 
    }

    public function delete($id)
    {
        PortfolioCategory::findOrFail($id)->delete();

        return redirect()->route('admin.portfolio-categories.index')->with('success','Category deleted successfully');
    }
}
