<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Tampilkan semua resep.
     */
    public function index()
    {
        $recipes = Recipe::with('category')->latest()->get();
        return view('recipes.index', compact('recipes'));
    }

    /**
     * Form tambah resep.
     */
    public function create()
    {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }

    /**
     * Simpan resep baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        Recipe::create($validated);

        return redirect()
            ->route('recipes.index')
            ->with('success', '🎉 Resep baru berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail resep.
     */
    public function show($id)
    {
        $recipe = Recipe::with('category')->findOrFail($id);
        return view('recipes.show', compact('recipe'));
    }

    /**
     * Form edit resep.
     */
    public function edit($id)
    {
        $recipe = Recipe::findOrFail($id);
        $categories = Category::all();
        return view('recipes.edit', compact('recipe', 'categories'));
    }

    /**
     * Update resep.
     */
    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($recipe->image && file_exists(storage_path('app/public/' . $recipe->image))) {
                unlink(storage_path('app/public/' . $recipe->image));
            }
            $validated['image'] = $request->file('image')->store('images', 'public');
        }

        $recipe->update($validated);

        return redirect()
            ->route('recipes.index')
            ->with('success', '✅ Resep berhasil diperbarui!');
    }

    /**
     * Hapus resep.
     */
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);

        if ($recipe->image && file_exists(storage_path('app/public/' . $recipe->image))) {
            unlink(storage_path('app/public/' . $recipe->image));
        }

        $recipe->delete();

        return redirect()
            ->route('recipes.index')
            ->with('success', '🗑️ Resep berhasil dihapus!');
    }
}
