<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    // Show all languages
    public function index()
    {
        $data = Language::all();
        return view('languages.index', compact('data'));
    }

    // Show create form
    public function create()
    {
        return view('languages.create');
    }

    // Store new language
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
        ]);

        Language::create([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return redirect()->route('languages.index')->with('success', 'Language added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $item = Language::findOrFail($id);
        return view('languages.edit', compact('item'));
    }

    // Update language
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
        ]);

        $item = Language::findOrFail($id);

        $item->update([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return redirect()->route('languages.index')->with('success', 'Language updated successfully');
    }

    // Delete language
    public function destroy($id)
    {
        $item = Language::findOrFail($id);
        $item->delete();

        return redirect()->route('languages.index')->with('success', 'Language deleted successfully');
    }
}