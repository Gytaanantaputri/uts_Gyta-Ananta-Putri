<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Tampilkan daftar resep favorit pengguna
     */
    public function index()
    {
        $user = Auth::user();
        $favorites = Favorite::with('recipe')
            ->where('user_id', $user->id)
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Simpan resep ke daftar favorit
     */
    public function store(Request $request)
    {
        $request->validate([
            'recipe_id' => 'required|exists:recipes,id',
        ]);

        $user = Auth::user();
        $recipeId = $request->recipe_id;

        // Cegah duplikasi favorite
        $alreadyFavorited = Favorite::where('user_id', $user->id)
            ->where('recipe_id', $recipeId)
            ->exists();

        if (!$alreadyFavorited) {
            Favorite::create([
                'user_id' => $user->id,
                'recipe_id' => $recipeId,
            ]);
        }

        return back()->with('success', '💖 Recipe added to favorites!');
    }

    /**
     * Hapus resep dari daftar favorit
     */
    public function destroy($id)
    {
        $user = Auth::user();

        Favorite::where('user_id', $user->id)
            ->where('recipe_id', $id)
            ->delete();

        return back()->with('success', '💔 Recipe removed from favorites!');
    }
}
