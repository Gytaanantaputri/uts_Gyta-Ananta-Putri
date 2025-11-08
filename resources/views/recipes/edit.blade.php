@extends('layouts.app')

@section('content')
<style>
.edit-box {
    background: linear-gradient(145deg, #ffe6f0, #ffd9ec);
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    width: 480px;
    margin: 40px auto;
    padding: 30px;
    text-align: center;
}

.edit-box h2 {
    color: #80061eff;
    font-weight: 700;
    margin-bottom: 20px;
}

.edit-box input,
.edit-box textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #80061eff;
    border-radius: 8px;
    background: #fff;
    margin-bottom: 15px;
    color: #333;
}

.edit-box textarea {
    height: 120px;
}

.edit-box .btn-update {
    width: 100%;
    background: #80061eff;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: .3s;
}

.edit-box .btn-update:hover {
    background: #80061eff;
}

.edit-box .back {
    display: inline-block;
    margin-top: 15px;
    color: #80061eff;
    font-size: 14px;
}
</style>

<div class="edit-box">
    <h2>Edit Recipe</h2>

    <form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $recipe->name }}" required>
        <textarea name="description" required>{{ $recipe->description }}</textarea>
        <button class="btn-update" type="submit">Update Recipe</button>
    </form>

    <a href="{{ route('recipes.index') }}" class="back">⬅ Back</a>
</div>
@endsection
