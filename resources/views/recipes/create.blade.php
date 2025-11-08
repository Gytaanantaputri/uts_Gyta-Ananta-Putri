@extends('layouts.app')

@section('content')
<style>
html, body {
    height: 100%;
    overflow-y: auto;
}

.create-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #931616ff 0%, #ffd6e0 50%, #fff0f6 100%);
    padding: 80px 20px;
}

.recipe-form-wrapper {
    background: #ffffff;
    width: 100%;
    max-width: 1000px;
    border-radius: 30px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    padding: 60px 80px;
    text-align: center;
    margin: 0 auto 80px auto;
}

.recipe-form-wrapper h2 {
    font-size: 34px;
    font-weight: 800;
    color: #931616ff;
    margin-bottom: 40px;
}

.recipe-form-wrapper input,
.recipe-form-wrapper textarea,
.recipe-form-wrapper select {
    width: 100%;
    padding: 16px 18px;
    border: 2px solid #931616ff;
    border-radius: 12px;
    background: #fafafa;
    color: #333;
    font-size: 17px;
    margin-bottom: 22px;
    transition: all 0.3s ease;
}

.recipe-form-wrapper input:focus,
.recipe-form-wrapper textarea:focus,
.recipe-form-wrapper select:focus {
    border-color: #931616ff;
    background: #fff;
    box-shadow: 0 0 10px rgba(0, 121, 107, 0.3);
    outline: none;
}

.recipe-form-wrapper textarea {
    min-height: 250px;
    resize: vertical;
}

.recipe-form-wrapper .btn-save {
    width: 100%;
    background: #931616ff;
    color: #fff;
    padding: 16px;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 18px;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.recipe-form-wrapper .btn-save:hover {
    background: #931616ff;
    transform: scale(1.02);
}

.recipe-form-wrapper .back {
    display: inline-block;
    margin-top: 25px;
    color: #931616ff;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: color 0.2s;
}

.recipe-form-wrapper .back:hover {
    color: #931616ff;
}

@media (max-width: 768px) {
    .recipe-form-wrapper {
        padding: 40px 30px;
    }
    .recipe-form-wrapper h2 {
        font-size: 26px;
    }
}
</style>

<div class="create-page">
    <div class="recipe-form-wrapper">
        <h2>🍱 Add a New Korean Recipe</h2>

        <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name" placeholder="Enter recipe name..." required>
            
            <textarea name="description" placeholder="Write your recipe details here..." required></textarea>
            
            <!-- Dropdown kategori -->
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <!-- Upload gambar -->
            <input type="file" name="image" accept="image/*">

            <button class="btn-save" type="submit">Save Recipe</button>
        </form>

        <a href="{{ route('recipes.index') }}" class="back">⬅ Back to Recipes</a>
    </div>
</div>
@endsection
