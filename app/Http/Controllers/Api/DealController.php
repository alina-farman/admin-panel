<?php

namespace App\Http\Controllers\Api;

use App\Models\Deal;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DealController extends Controller
{
    public function index()
{
    // Pehle active deal
    $deal = Deal::where('is_active', 1)->first();

    // Agar active nahi mili, to last created deal
    if (!$deal) {
        $deal = Deal::latest()->first();
    }
    return view('admin.pages.events.index', compact('deal'));

    // Agar bilkul bhi deal nahi
    if (!$deal) {
        return response()->json([
            'status' => false,
            'message' => 'No deal available yet',
            'data' => null
        ], 200);
    }

    return response()->json([
        'status' => true,
        'message' => 'Fetched successfully',
        'data' => $deal,
    ], 200);
}


    // POST: store event
   public function store(Request $request,  Deal $deal)
    {
        $request->validate([
            'details' =>'nullable',
        ]);
         Deal::query()->update(['is_active' => 0]);
         Deal::create([
            'details' => $request->details,
            'is_active' => $request->has('is_active'),
        ]);

        if (!$deal) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $deal->errors()
            ],422);

       return response()->json([
        'status' => true,
        'message' => 'Created Successfully',
        'data' => $deal,
       ], 200);

    }
}

    public function show($id)
    {
        $deal = Deal::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'Fetched Successfully',
            'data' => $deal,
        ], 200);
        if(!$deal){
            return response()->json([
                'status' => false,
                'message' => 'Event not found',
            ], 404);
        }
    }
   public function update(Request $request, Deal $deal)
    {

        $deal->update([
            'details' => $request->details,
            'is_active' => $request->has('is_active'),
        ]);

            if (!$deal) {
                return response()->json([
                    'status' => false,
                    'message' => 'event not found',
                ], 404);
            }


            return response()->json([
                'status' => true,
                'message' => 'event updated successfully',
                'data' => $deal
            ], 200);
      }

       public function destroy(Deal $deal)
    {

        if (!$deal) {
            return response()->json([
                'status' => false,
                'message' => 'event not found',
                ], 404);
        }

        $deal->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted Successfully',
        ], 200);
    }
}
