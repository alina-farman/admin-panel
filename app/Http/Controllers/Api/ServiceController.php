<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
     public function index()
    {
        $services = Service::latest()->get();
        if($services){
            return response()->json([
                'status' => true,
                'message' => 'fetched successfully',
                'data' => $services,
            ],200);
        }

        return response()->json([
            'status' => false,
            'message' => 'data not fetched',
        ],404);
    }

    // POST: store service
    public function store(Request $request)
    {
        $request->validate([
            'service' => 'required',
            'description' => 'required',
        ]);

        if ($request->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $request->errors()
            ],422);

        $service = Service::create($request->all());

        $service = Service::create([
        'service' => $request->service,
        'description' => $request->description,
       ]);

       return response()->json([
        'status' => true,
        'message' => 'Created Successfully',
        'data' => $service,
       ], 200);
    }
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'Fetched Successfully',
            'data' => $service,
        ], 200);
        if(!$service){
            return response()->json([
                'status' => false,
                'message' => 'Service not found'
            ], 404);
        }
    }
    public function update(Request $request, $id)
        {
            $service = Service::find($id);

            if (!$service) {
                return response()->json([
                    'status' => false,
                    'message' => 'Service not found'
                ], 404);
            }

            $service->update($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Service updated successfully',
                'data' => $service
            ], 200);
        }

       public function delete($id)
       {
        $service = Service::findOrFail($id);
        if( $service->delete($id)){
            return response()->json([
                'status' => true,
                'message' => 'Deleted Successfully',
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => 'Data Not Found',
        ], 404);
    }
}
