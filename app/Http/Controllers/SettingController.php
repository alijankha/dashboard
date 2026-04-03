<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // List all settings
    public function index()
    {
        $data = Setting::latest()->paginate(10);
        return view('settings.index', compact('data'));
    }

    // Show create form
    public function create()
    {
        return view('settings.create');
    }

    // Store new setting
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|max:255|unique:settings,key',
            'value' => 'required|string|max:255',
        ]);

        Setting::create([
            'key' => $request->key,
            'value' => $request->value,
        ]);

        return redirect()->route('settings.index')->with('success', 'Setting added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $item = Setting::findOrFail($id);
        return view('settings.edit', compact('item'));
    }

    // Update setting
    public function update(Request $request, $id)
    {
        $request->validate([
            'key' => 'required|string|max:255|unique:settings,key,' . $id,
            'value' => 'required|string|max:255',
        ]);

        $item = Setting::findOrFail($id);
        $item->update([
            'key' => $request->key,
            'value' => $request->value,
        ]);

        return redirect()->route('settings.index')->with('success', 'Setting updated successfully');
    }

    // Delete setting
    public function destroy($id)
    {
        $item = Setting::findOrFail($id);
        $item->delete();

        return redirect()->route('settings.index')->with('success', 'Setting deleted successfully');
    }
}