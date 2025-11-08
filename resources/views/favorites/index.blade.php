@extends('layouts.app')

@section('content')
<style>
    body {
        background: url('/img/pasar korea.jpg') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        position: relative;
        height: 100vh;
        overflow: hidden;
    }

    /* Overlay merah menyala di depan foto */
    body::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(255, 0, 0, 0.7); /* merah menyala samar */
        z-index: 0;
    }

    .favorites-wrapper {
        position: relative;
        z-index: 1;
        max-width: 1100px;
        margin: 40px auto;
        padding: 30px;
        text-align: center;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        backdrop-filter: blur(16px);
        box-shadow: 0 8px 25px rgba(255, 0, 60, 0.5);
    }

    .favorites-wrapper h1 {
        color: #ffffff;
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 28px;
        text-shadow: 0 3px 12px rgba(0,0,0,0.8), 0 0 10px rgba(255,255,255,0.6);
        letter-spacing: 1px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
        align-items: start;
    }

    .card {
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.25);
        border-radius: 18px;
        padding: 20px;
        text-align: left;
        box-shadow: 0 6px 22px rgba(0, 0, 0, 0.35);
        transition: 0.3s;
        color: #ffffff;
    }

    .card:hover {
        transform: translateY(-6px);
        background: rgba(255,255,255,0.25);
        box-shadow: 0 10px 30px rgba(255, 80, 80, 0.6);
    }

    .card h3 {
        color: #ffffff;
        font-weight: 800;
        font-size: 21px;
        margin-bottom: 12px;
        text-shadow: 0 3px 8px rgba(0,0,0,0.7), 0 0 8px rgba(255,255,255,0.6);
    }

    .card p {
        color: #fdfdfd;
        font-size: 15px;
        line-height: 1.7;
        min-height: 60px;
        text-shadow: 0 2px 6px rgba(0,0,0,0.6);
    }

    .card .actions {
        display: flex;
        gap: 10px;
        margin-top: 16px;
    }

    .btn-view {
        flex: 1;
        background: linear-gradient(135deg, #ffffff, #ffe1e9);
        color: #d90032;
        padding: 10px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        text-align: center;
        transition: 0.3s;
        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
    }
    .btn-view:hover { background: linear-gradient(135deg, #ffe6eb, #ffffff); }

    .btn-remove {
        flex: 1;
        background: linear-gradient(135deg, #80061eff, #b00020);
        color: #fff;
        padding: 10px;
        border-radius: 10px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
    }
    .btn-remove:hover { background: linear-gradient(135deg, #650d0dff, #8b001b); }

    .empty {
        margin-top: 40px;
        color: #ffffff;
        font-style: italic;
        font-size: 18px;
        text-shadow: 0 3px 10px rgba(0,0,0,0.6);
    }

    @media (max-width: 760px) {
        .favorites-wrapper { padding: 20px; }
        .grid { grid-template-columns: 1fr; }
    }
</style>

<div class="favorites-wrapper">
    <h1> My Favorite Korean Recipes</h1>

    @if($favorites->count() > 0)
        <div class="grid">
            @foreach($favorites as $favorite)
                @php $r = $favorite->recipe; @endphp

                <div class="card">
                    @if($r)
                        <h3>🍜 {{ $r->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($r->description, 140) }}</p>

                        <div class="actions">
                            <a href="{{ route('recipes.show', $r->id) }}" class="btn-view">View </a>

                            <form action="{{ route('favorites.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Remove from favorites?');" style="flex:1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">Remove </button>
                            </form>
                        </div>
                    @else
                        <h3 class="text-muted">Recipe removed</h3>
                        <p class="text-muted">Resep ini sudah tidak tersedia.</p>

                        <div class="actions">
                            <form action="{{ route('favorites.destroy', $favorite->recipe_id) }}" method="POST" onsubmit="return confirm('Remove from favorites?');" style="flex:1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-remove">Remove </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="empty">No favorite recipes yet Start saving your favorite Korean dishes!</p>
    @endif
</div>
@endsection