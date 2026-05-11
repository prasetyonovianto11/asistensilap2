<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        return response()->json(MenuItem::with('foodCategory')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|numeric|min:0',
            'description'      => 'nullable|string',
            'food_category_id' => 'required|exists:food_categories,id',
        ]);

        $item = MenuItem::create($validated);
        return response()->json($item->load('foodCategory'), 201);
    }

    public function show(string $id)
    {
        $item = MenuItem::with('foodCategory')->find($id);

        if (!$item) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }

        return response()->json($item, 200);
    }

    public function update(Request $request, string $id)
    {
        $item = MenuItem::find($id);

        if (!$item) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }

        $validated = $request->validate([
            'name'             => 'sometimes|required|string|max:255',
            'price'            => 'sometimes|required|numeric|min:0',
            'description'      => 'nullable|string',
            'food_category_id' => 'sometimes|required|exists:food_categories,id',
        ]);

        $item->update($validated);
        return response()->json($item->load('foodCategory'), 200);
    }

    public function destroy(string $id)
    {
        $item = MenuItem::find($id);

        if (!$item) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }

        $item->delete();
        return response()->json(['message' => 'Menu item deleted successfully'], 200);
    }
}