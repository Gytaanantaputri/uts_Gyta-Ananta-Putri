<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍜 Gyge’s K-Food Recipe</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* 🌶️ BACKGROUND HOT RED GRADIENT + FOTO SAMAR */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(145deg, #b30000, #ff1a1a, #800000);
            position: relative;
            overflow-x: hidden;
        }

        /* FOTO DI BACKGROUND LUAR AREA MERAH */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: url('{{ asset('img/pasar korea.jpg') }}') center/cover no-repeat;
            opacity: 0.3;
            z-index: -1;
        }

        /* EMOJI BACKGROUND MENGAMBANG */
        .emoji-bg {
            position: fixed;
            inset: 0;
            z-index: 1; 
            overflow: hidden;
            pointer-events: none;
        }

        .emoji {
            position: absolute;
            font-size: 40px;
            opacity: 0.5;
            animation: float 25s ease-in-out infinite;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(10deg); }
            50% { transform: translateY(0) rotate(-10deg); }
            75% { transform: translateY(15px) rotate(5deg); }
        }

        nav {
            width: 100%;
            background: rgba(60, 0, 0, 0.9);
            padding: 18px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.4);
            position: relative;
            z-index: 1002;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
        }

        nav ul {
            display: flex;
            gap: 25px;
            list-style: none;
            align-items: center;
        }

        nav ul li a, .dropdown-btn {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        nav ul li a:hover, .dropdown-btn:hover {
            color: #ffb3b3;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 180px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.25);
            border-radius: 8px;
            top: 45px;
            left: 0;
            z-index: 2000;
            overflow: hidden;
        }

        .dropdown-content a {
            color: #800000;
            padding: 10px 18px;
            text-decoration: none;
            display: block;
            font-weight: 500;
        }

        .dropdown-content a:hover {
            background-color: #ffe5e5;
        }

        .dropdown.show .dropdown-content {
            display: block;
        }

        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            position: relative;
            z-index: 2;
        }

        .content-box {
            background: rgba(255, 255, 255, 0.3);
            padding: 50px 70px;
            border-radius: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            max-width: 1200px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1.2s ease-in-out;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(6px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        footer {
            background: rgba(60, 0, 0, 0.95);
            text-align: center;
            padding: 15px;
            color: #ffffff;
            font-size: 14px;
            box-shadow: 0 -3px 10px rgba(0,0,0,0.5);
            position: relative;
            z-index: 1002;
        }

        footer span {
            font-weight: 600;
            color: #ffb3b3;
        }

        .recipes-wrapper {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            text-align: left;
            position: relative;
            z-index: 3;
            border-radius: 20px;
            padding: 30px 20px;
        }

        .recipes-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0.15;
            border-radius: 20px;
            z-index: 0;
        }

        .recipes-wrapper > * {
            position: relative;
            z-index: 1;
        }

        .recipes-wrapper .heading {
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #931616ff;
            text-align: center;
        }

        .btn-add {
            background: #931616ff;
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
            background: #fff;
            color: #931616ff;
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
            border: 3px solid #931616ff;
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

        .card h3 {
            font-size: 20px;
            color: #931616ff;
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

        /* --- 🟢 Tambahan CSS agar tombol sejajar & sama ukuran --- */
        .btn-group {
            display: flex;
            gap: 8px;
            margin-top: 14px;
            justify-content: space-between;
        }

        .btn-group a.btn,
        .btn-group button.btn {
            flex: 1;
            text-align: center;
            border-radius: 6px;
            padding: 10px 0;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
            height: 42px;
        }

        .btn-detail { background: #37b3c1ff; color: #fff; }
        .btn-detail:hover { background: #37b3c1ff; }
        .btn-edit { background: #bfb334ff; color: #000; }
        .btn-edit:hover { background: #bfb334ff; }
        .btn-delete { background: #931616ff; color: #fff; }
        .btn-delete:hover { background: #931616ff; }
        .btn-save { background: #a85050ff; color: white; }
        .btn-save:hover { background: #a85050ff; transform: scale(1.05); }

        .empty { text-align: center; font-style: italic; color: #555; margin-top: 40px; }
    </style>
</head>
<body>
    <div class="emoji-bg">
        <span class="emoji" style="top:5%; left:10%;">🍜</span>
        <span class="emoji" style="top:15%; left:70%;">🥢</span>
        <span class="emoji" style="top:25%; left:25%;">🍶</span>
        <span class="emoji" style="top:35%; left:85%;">🍙</span>
        <span class="emoji" style="top:45%; left:15%;">🍡</span>
        <span class="emoji" style="top:55%; left:60%;">🍲</span>
        <span class="emoji" style="top:65%; left:30%;">🍛</span>
        <span class="emoji" style="top:75%; left:75%;">🌶️</span>
        <span class="emoji" style="top:85%; left:50%;">🥟</span>
        <span class="emoji" style="top:95%; left:20%;">🍢</span>
        <span class="emoji" style="top:10%; left:40%;">🍱</span>
        <span class="emoji" style="top:60%; left:80%;">🥘</span>
        <span class="emoji" style="top:20%; left:55%;">🍥</span>
        <span class="emoji" style="top:70%; left:10%;">🥮</span>
    </div>

    <nav>
        <div class="brand">🍜 Gyge’s Korean Meal</div>
        <ul>
            <li><a href="/dashboard">Home</a></li>
            <li><a href="{{ route('recipes.index') }}">Recipes</a></li>
            <li><a href="{{ route('categories.index') }}">Categories</a></li>

            <li class="dropdown">
                <button class="dropdown-btn" id="dropdownToggle">More ▾</button>
                <div class="dropdown-content" id="dropdownMenu">
                    <a href="{{ route('favorites.index') }}">Favorites</a>
                    <a href="{{ route('contacts.index') }}">Contact</a>
                    <a href="{{ route('about') }}">About</a>
                </div>
            </li>

            <li><a href="{{ route('profile') }}">Profile</a></li>
            <li>
                <a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
            </li>
        </ul>
    </nav>

    <div class="main">
        <div class="content-box">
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

                            <form action="{{ route('favorites.store') }}" method="POST" style="flex:1;">
                                @csrf
                                <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                                <button type="submit" class="btn btn-save">Save</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                    <p class="empty">No recipes found. Start adding your favorite Korean Meal recipes </p>
                @endif
            </div>
        </div>
    </div>

    <footer>
        © 2025 <span>Gyge’s Korean Meal Recipe</span> | Taste The Hot Korean  
    </footer>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <script>
        const dropdown = document.querySelector('.dropdown');
        const toggle = document.getElementById('dropdownToggle');

        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    </script>
</body>
</html>
