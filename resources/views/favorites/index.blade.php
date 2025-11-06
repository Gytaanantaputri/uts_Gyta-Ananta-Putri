@extends('layouts.app')

@section('content')
<style>
    .favorites-wrapper {
        max-width: 1100px;
        margin: 40px auto;
        padding: 30px;
        text-align: center;
        background: rgba(255,255,255,0.9);
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .favorites-wrapper h1 {
        color: #104f44;
        font-size: 32px;
        margin-bottom: 24px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 22px;
        align-items: start;
    }

    .card {
        background: #fff;
        border: 3px solid #104f44;
        border-radius: 12px;
        padding: 18px;
        text-align: left;
        box-shadow: 0 6px 12px rgba(0,0,0,0.06);
        position: relative;
    }

    .card h3 {
        color: #104f44;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 10px;
    }

    .card p {
        color: #444;
        font-size: 14px;
        line-height: 1.6;
        min-height: 60px;
    }

    .card .actions {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    .btn-view {
        flex: 1;
        background: #1b9c6a; /* hijau lembut */
        color: #fff;
        padding: 10px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        text-align: center;
    }
    .btn-view:hover { background: #147a51; }

    .btn-remove {
        flex: 1;
        background: #ea2027;
        color: #fff;
        padding: 10px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-remove:hover { background: #c70000; }

    .empty {
        margin-top: 40px;
        color: #777;
        font-style: italic;
    }

    @media (max-width: 760px) {
        .favorites-wrapper { padding: 20px; }
        .grid { grid-template-columns: 1fr; }
    }
</style>

<div class="favorites-wrapper">
    <h1>💚 My Favorite Recipes</h1>

    @if($favorites->count() > 0)
        <div class="grid">
            @foreach($favorites as $favorite)
                @php $r = $favorite->recipe; @endphp

                <div class="card">
                    @if($r)
                        <h3>🍜 {{ $r->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($r->description, 140) }}</p>

                        <div class="actions">
                            <!-- VIEW: link ke recipes.show -->
                            <a href="{{ route('recipes.show', $r->id) }}" class="btn-view">View 🍽️</a>

                            <!-- REMOVE: form delete favorites -->
                            <form action="{{ route('favorites.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Remove from favorites?');" style="flex:1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">Remove 💔</button>
                            </form>
                        </div>
                    @else
                        <h3 class="text-muted">Recipe removed</h3>
                        <p class="text-muted">Resep ini sudah tidak tersedia.</p>

                        <div class="actions">
                            <form action="{{ route('favorites.destroy', $favorite->recipe_id) }}" method="POST" onsubmit="return confirm('Remove from favorites?');" style="flex:1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">Remove 💔</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="empty">No favorite recipes yet 💖 Start saving your favorite Korean dishes!</p>
    @endif
</div>
@endsection
