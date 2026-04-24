<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
     public function index()
    {
        $services = Service::all();
        return view('admin.pages.services.index', compact('services'));
    }
    public function create()
    {
        $services = Service::all();
        return view('admin.pages.services.create', compact('services'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'service' => 'required',
            'description' => 'required',
        ]);
        $service = Service::create([
            'service' => $request->service,
            'description' => $request->description,
        ]);
        return redirect()->route('admin.services.index')->with('success', 'Created');
    }
    public function edit(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        return view('admin.pages.services.edit', compact('service'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'service' => 'required',
            'description' => 'required',
        ]);
        $service = Service::findOrFail($id);
        $service->update([
            'service' => $request->service,
            'description' => $request->description,
        ]);
        return redirect()->route('admin.services.index')->with('success', 'Updated');
    }
    public function delete($id)
    {
        $service = Service::findOrFail($id);
        $service->delete($id);

        return redirect()->route('admin.services.index')->with('success', 'Deleted');
    }
}
