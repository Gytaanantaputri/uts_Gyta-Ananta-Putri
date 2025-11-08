@extends('layouts.app')

@section('content')
<div style="max-width: 500px; margin: 40px auto; text-align:center;">
    <h2>Edit Category</h2>
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ $category->name }}" required
               style="padding:10px;width:100%;margin-top:15px;border-radius:8px;border:1px solid #ccc;">
        <button type="submit" style="margin-top:15px;background:#931616ff;color:#fff;padding:10px 20px;border:none;border-radius:8px;">
            Update
        </button>
    </form>
</div>
@endsection
