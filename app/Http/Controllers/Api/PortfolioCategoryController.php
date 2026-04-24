<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\PortfolioCategory;
use App\Http\Controllers\Controller;

class PortfolioCategoryController extends Controller
{
    // GET all categories
    public function index()
    {
        $categories = PortfolioCategory::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Fetched successfully',
            'data' => $categories
        ], 200);
    }

    // STORE category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = PortfolioCategory::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Created Successfully',
            'data' => $category
        ], 201);
    }

    // SHOW single category
    public function show($id)
    {
        $category = PortfolioCategory::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Fetched Successfully',
            'data' => $category
        ], 200);
    }

    // UPDATE category
    public function update(Request $request, $id)
    {
        $category = PortfolioCategory::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $category->update($request->only('name'));

        return response()->json([
            'status' => true,
            'message' => 'Updated Successfully',
            'data' => $category
        ], 200);
    }

    // DELETE category
    public function destroy($id)
    {
        $category = PortfolioCategory::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted Successfully'
        ], 200);
    }
}
