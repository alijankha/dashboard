<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    // Show all cities
    public function index()
    {
        // Latest cities first, 10 per page
        $cities = City::latest()->paginate(10);
        return view('cities.index', compact('cities'));
    }

    // Show create form
    public function create()
    {
        return view('cities.create');
    }

    // Store new city
    public function store(Request $request)
    {
        // Validate input
       $request->validate([
    'name' => 'required|string|max:255|unique:cities,city_name',
]);

// Create
City::create([
    'city_name' => $request->name,
]);

        return redirect()->route('cities.index')
            ->with('success', 'City added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $city = City::findOrFail($id);
        return view('cities.edit', compact('city'));
    }

    // Update existing city
    public function update(Request $request, $id)
    {
        $city = City::findOrFail($id);

        // Validate, ignoring current city ID for unique check
       $request->validate([
    'name' => 'required|string|max:255|unique:cities,city_name',
]);

// Create
City::create([
    'city_name' => $request->name,
]);

        return redirect()->route('cities.index')
            ->with('success', 'City updated successfully');
    }

    // Delete city
    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->route('cities.index')
            ->with('success', 'City deleted successfully');
    }
}