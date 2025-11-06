@extends('layouts.app')

@section('content')
<style>
    .recipes-wrapper {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        text-align: left;
    }

    .heading {
        font-size: 34px;
        font-weight: 700;
        margin-bottom: 25px;
        color: #104f44;
        text-align: center;
    }

    .btn-add {
        background: #104f44;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        display: inline-block;
        transition: .3s;
        margin-bottom: 30px;
        text-align: center;
    }

    .btn-add:hover {
        background: #0a3730;
        transform: scale(1.05);
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 25px;
        margin-top: 15px;
    }

    .card {
        background: #ffe6f0;
        border: 3px solid #104f44;
        padding: 20px;
        border-radius: 16px;
        text-align: left;
        box-shadow: 0 6px 10px rgba(0,0,0,0.1);
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.2);
    }

    .card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: #104f44;
        border-top-left-radius: 16px;
        border-bottom-left-radius: 16px;
    }

    .card h3 {
        font-size: 20px;
        color: #104f44;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .card p {
        color: #333;
        opacity: 0.9;
        font-size: 14px;
        line-height: 1.6;
        min-height: 45px;
    }

    .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }

    a.btn,
    button.btn {
        flex: 1;
        padding: 8px 0;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        transition: .3s;
    }

    .btn-detail {
        background: #00a8a8;
        color: #fff;
    }
    .btn-detail:hover {
        background: #008080;
    }

    .btn-edit {
        background: #ffc312;
        color: #000;
    }
    .btn-edit:hover {
        background: #e0a800;
    }

    .btn-delete {
        background: #ea2027;
        color: #fff;
    }
    .btn-delete:hover {
        background: #c70000;
    }

    .btn-save {
        background: #ff69b4;
        color: white;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: .3s;
    }
    .btn-save:hover {
        background: #ff4081;
        transform: scale(1.05);
    }

    .empty {
        text-align: center;
        font-style: italic;
        color: #555;
        margin-top: 40px;
    }
</style>

<div class="recipes-wrapper">
    <h1 class="heading">Korean Recipes</h1>

    <div style="text-align:center;">
        <a href="{{ route('recipes.create') }}" class="btn-add">+ Add New Recipe</a>
    </div>

    @if($recipes->count() > 0)
    <div class="grid">
        @foreach($recipes as $recipe)
        <div class="card">
            <h3>{{ $recipe->name }}</h3>
            <p>{{ Str::limit($recipe->description, 60) }}</p>

            <div class="btn-group">
                <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-detail">View</a>
                <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-edit">Edit</a>

                <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" style="flex:1;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete" onclick="return confirm('Delete this recipe?')">Delete</button>
                </form>

                <!-- Tombol Save ke Favorites -->
                <form action="{{ route('favorites.store') }}" method="POST" style="flex:1;">
                    @csrf
                    <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                    <button type="submit" class="btn btn-save">💖 Save</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @else
        <p class="empty">No recipes found. Start adding your favorite K-Food recipes 💖</p>
    @endif
</div>
@endsection
