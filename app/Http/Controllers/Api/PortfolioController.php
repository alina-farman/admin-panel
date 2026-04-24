<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    // GET all portfolios
    public function index()
    {
        $portfolios = Portfolio::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Fetched successfully',
            'data' => $portfolios
        ], 200);
    }

    // STORE portfolio
    public function store(Request $request)
    {
        $validated = $request->validate([
            'img' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'category_id' => 'required|integer',
        ]);

        // Image upload
        $imageName = time() . '.' . $request->img->extension();
        $request->img->move(public_path('images/portfolio'), $imageName);

        $portfolio = Portfolio::create([
            'img' => $imageName,
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Created Successfully',
            'data' => $portfolio
        ], 201);
    }

    // SHOW single portfolio
    public function show($id)
    {
        $portfolio = Portfolio::find($id);

        if (!$portfolio) {
            return response()->json([
                'status' => false,
                'message' => 'Portfolio not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Fetched Successfully',
            'data' => $portfolio
        ], 200);
    }

    // UPDATE portfolio
    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::find($id);

        if (!$portfolio) {
            return response()->json([
                'status' => false,
                'message' => 'Portfolio not found'
            ], 404);
        }

        if ($request->hasFile('img')) {
            $imageName = time() . '.' . $request->img->extension();
            $request->img->move(public_path('images/portfolio'), $imageName);
            $portfolio->img = $imageName;
        }

        $portfolio->update($request->only('description', 'category_id'));

        return response()->json([
            'status' => true,
            'message' => 'Updated Successfully',
            'data' => $portfolio
        ], 200);
    }

    // DELETE portfolio
    public function destroy($id)
    {
        $portfolio = Portfolio::find($id);

        if (!$portfolio) {
            return response()->json([
                'status' => false,
                'message' => 'Portfolio not found'
            ], 404);
        }

        $portfolio->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted Successfully'
        ], 200);
    }
}
