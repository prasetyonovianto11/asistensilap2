<?php

namespace App\Http\Controllers;

use App\Models\FoodCategory;
use Illuminate\Http\Request;

class FoodCategoryController extends Controller
{
    public function index()
    {
        return response()->json(FoodCategory::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = FoodCategory::create($validated);
        return response()->json($category, 201);
    }

    public function show(string $id)
    {
        $category = FoodCategory::find($id);

        if (!$category) {
            return response()->json(['message' => 'Food category not found'], 404);
        }

        return response()->json($category, 200);
    }

    public function update(Request $request, string $id)
    {
        $category = FoodCategory::find($id);

        if (!$category) {
            return response()->json(['message' => 'Food category not found'], 404);
        }

        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);
        return response()->json($category, 200);
    }

    public function destroy(string $id)
    {
        $category = FoodCategory::find($id);

        if (!$category) {
            return response()->json(['message' => 'Food category not found'], 404);
        }

        $category->delete();
        return response()->json(['message' => 'Food category deleted successfully'], 200);
    }
}