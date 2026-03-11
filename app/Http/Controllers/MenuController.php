<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $query = MenuItem::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $menuItems = $query->paginate(10);
        $categories = MenuItem::distinct('category')->pluck('category');

        return view('menu.index', compact('menuItems', 'categories'));
    }

    public function create(): View
    {
        $categories = ['Filipino meals', 'Seafood', 'Grilled meals', 'Snacks', 'Drinks', 'Group meals', 'Buffet'];
        return view('menu.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|in:Filipino meals,Seafood,Grilled meals,Snacks,Drinks,Group meals,Buffet',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);

        MenuItem::create($validated);

        return redirect()->route('menu.index')->with('success', 'Menu item created successfully!');
    }

    public function edit(MenuItem $menuItem): View
    {
        $categories = ['Filipino meals', 'Seafood', 'Grilled meals', 'Snacks', 'Drinks', 'Group meals', 'Buffet'];
        return view('menu.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|in:Filipino meals,Seafood,Grilled meals,Snacks,Drinks,Group meals,Buffet',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);

        $menuItem->update($validated);

        return redirect()->route('menu.index')->with('success', 'Menu item updated successfully!');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()->route('menu.index')->with('success', 'Menu item deleted successfully!');
    }
}
