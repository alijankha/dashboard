<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    // Show all countries
    public function index()
    {
        // Pagination added for large datasets
        $countries = Country::latest()->paginate(10);
        return view('countries.index', compact('countries'));
    }

    // Show create form
    public function create()
    {
        return view('countries.create');
    }

    // Store new country
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,country_name',
        ]);

        // Create country using correct column
        Country::create([
            'country_name' => $request->name,
        ]);

        return redirect()->route('countries.index')
            ->with('success', 'Country added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $country = Country::findOrFail($id);
        return view('countries.edit', compact('country'));
    }

    // Update country
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,country_name,' . $id,
        ]);

        $country = Country::findOrFail($id);

        $country->update([
            'country_name' => $request->name, // ✅ Use correct column
        ]);

        return redirect()->route('countries.index')
            ->with('success', 'Country updated successfully');
    }

    // Delete country
    public function destroy($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();

        return redirect()->route('countries.index')
            ->with('success', 'Country deleted successfully');
    }
}