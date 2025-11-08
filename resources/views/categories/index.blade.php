@extends('layouts.app')

@section('content')
<style>
    .container {
        max-width: 1000px;
        margin: 60px auto;
        text-align: center;
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    h2 {
        color: #931616ff;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        font-size: 18px;
    }

    th, td {
        padding: 16px;
        border: 1px solid #ddd;
        text-align: center;
    }

    th {
        background: #931616ff;
        color: #ffffff;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        background: #fff0f6;
        color: #333;
    }

    /* tombol */
    a.btn, button.btn {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 8px;
        border: none;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
        font-size: 15px;
    }

    .btn-add {
        background: #931616ff;
        color: #fff;
        margin-bottom: 20px;
    }

    .btn-add:hover {
        background: #931616ff;
    }

    .btn-edit {
        background: #ffc312;
        color: #000;
    }

    .btn-edit:hover {
        background: #e0aa10;
    }

    .btn-delete {
        background: #ea2027;
        color: #fff;
    }

    .btn-delete:hover {
        background: #c31419;
    }

    /* efek hover baris */
    tr:hover td {
        background-color: #ffe0ea;
    }
</style>

<div class="container">
    <h2>📂 Manage Categories</h2>

    <a href="{{ route('categories.create') }}" class="btn btn-add">+ Add New Category</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Actions</th>
        </tr>

        @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td style="font-weight: 600;">{{ $category->name }}</td>
            <td>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-edit">✏️ Edit</a>

                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this category?')">🗑 Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
