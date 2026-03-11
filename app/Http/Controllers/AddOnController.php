<?php

namespace App\Http\Controllers;

use App\Models\AddOn;
use Illuminate\Http\Request;

class AddOnController extends Controller
{
    public function index()
    {
        $addOns = AddOn::orderBy('category')->orderBy('name')->paginate(10);
        return view('admin.add-ons.index', compact('addOns'));
    }

    public function create()
    {
        $categories = ['bedding', 'furnishing', 'amenities', 'service', 'food'];
        return view('admin.add-ons.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:add_ons',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'icon' => 'nullable|string',
            'category' => 'required|string|in:bedding,furnishing,amenities,service,food',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        AddOn::create($validated);

        return redirect()->route('add-ons.index')
            ->with('success', 'Add-on created successfully.');
    }

    public function edit(AddOn $addOn)
    {
        $categories = ['bedding', 'furnishing', 'amenities', 'service', 'food'];
        return view('admin.add-ons.edit', compact('addOn', 'categories'));
    }

    public function update(Request $request, AddOn $addOn)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:add_ons,name,' . $addOn->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'icon' => 'nullable|string',
            'category' => 'required|string|in:bedding,furnishing,amenities,service,food',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $addOn->update($validated);

        return redirect()->route('add-ons.index')
            ->with('success', 'Add-on updated successfully.');
    }

    public function destroy(AddOn $addOn)
    {
        $addOn->delete();

        return redirect()->route('add-ons.index')
            ->with('success', 'Add-on deleted successfully.');
    }

    public function getActive()
    {
        return response()->json(
            AddOn::where('is_active', true)
                ->orderBy('category')
                ->orderBy('name')
                ->get()
        );
    }
}
