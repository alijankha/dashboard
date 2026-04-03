<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    // List all services
    public function index()
    {
        // Fetch all services from DB
        $services = Service::all(); 

        // Pass to Blade
        return view('services.index', compact('services'));
    }

    // Show create form
    public function create()
    {
        return view('services.create');
    }

    // Store new service
    public function store(Request $request)
    {
        Service::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('services.index')->with('success', 'Service added!');
    }

    // Show edit form
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('services.edit', compact('service'));
    }

    // Update service
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $service->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('services.index')->with('success', 'Service updated!');
    }

    // Delete service
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service deleted!');
    }
}