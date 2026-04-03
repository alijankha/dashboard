<?php

namespace App\Http\Controllers;

use App\Models\Seo;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    // Show all SEO records with pagination
    public function index()
    {
        $data = Seo::latest()->paginate(10); // Pagination
        return view('seo.index', compact('data'));
    }

    // Show create form
    public function create()
    {
        return view('seo.create');
    }

    // Store new SEO record
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'meta_description' => 'required|string',
        ]);

        Seo::create([
            'title' => $request->title,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->route('seo.index')->with('success', 'SEO added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $item = Seo::findOrFail($id);
        return view('seo.edit', compact('item'));
    }

    // Update SEO record
    public function update(Request $request, $id)
    {
        $item = Seo::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'meta_description' => 'required|string',
        ]);

        $item->update([
            'title' => $request->title,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->route('seo.index')->with('success', 'SEO updated successfully');
    }

    // Delete SEO record
    public function destroy($id)
    {
        $item = Seo::findOrFail($id);
        $item->delete();

        return redirect()->route('seo.index')->with('success', 'SEO deleted successfully');
    }
}