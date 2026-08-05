<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return response()->json(
            Category::where('user_id', $request->user()->id)->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

        ]);

        $validated['user_id'] = $request->user()->id;
        $category = Category::create($validated);

        return response()->json($category, 201);
    }

    public function destroy(string $id)
    {
        $category = Category::where('id', $id)
                            ->where('user_id', $request->user()->id)
                            ->first();

        if(!$category) {
            return response()->json(['message' => 'kategori tidak ditemukan'], 404);
        }

        $category->delete();
        return response()->json(['message' => 'kategori berhasil dihapus']);
    }
}
