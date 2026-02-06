<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = \App\Models\Menu::with('category')->latest()->get();
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        // Auto-create Special Food category if it doesn't exist (Failsafe for user)
        \App\Models\Category::firstOrCreate(
            ['name' => 'Special Food'],
            ['type' => 'food']
        );

        $categories = \App\Models\Category::all();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'nullable|numeric',
            'price_hot' => 'nullable|numeric',
            'price_ice' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image',
            'stock' => 'required|integer',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        \App\Models\Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu created successfully');
    }

    public function edit(string $id)
    {
        $menu = \App\Models\Menu::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $menu = \App\Models\Menu::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'price' => 'nullable|numeric',
            'price_hot' => 'nullable|numeric',
            'price_ice' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image',
            'stock' => 'required|integer',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated successfully');
    }

    public function destroy(string $id)
    {
        \App\Models\Menu::destroy($id);
        return back()->with('success', 'Menu deleted');
    }
}
