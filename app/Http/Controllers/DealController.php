<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deal;

class DealController extends Controller
{
     public function index()
    {
        $deal = Deal::first();
        return view('admin.pages.events.index', compact('deal'));
    }
    public function create()
    {
        return view('admin.pages.events.create');
    }
    public function store(Request $request )
    {
         Deal::query()->update(['is_active' => 0]);

          Deal::create([
            'details' => $request->details,
            'is_active' => $request->has('is_active'),
        ]);
        return redirect()->route('admin.events.index')->with('success', 'Created');
    }
public function edit(Request $request, $id)
    {
        $deal = Deal::findOrFail($id);
        return view('admin.pages.events.edit', compact('deal'));
    }
    public function update(Request $request, $id)
    {

    $request->validate([
        'details' =>'required|string|max:255',
         ]);

        $deal = Deal::findOrFail($id);
       $deal->update([
        'details' => $request->details,
       ]);
        return redirect()->route('admin.events.index')->with('success', 'Updated');
    }
    public function delete($id)
    {
            Deal::findOrFail($id)->delete();

        return redirect()->route('admin.events.index')->with('success', 'Deleted');
    }
}
