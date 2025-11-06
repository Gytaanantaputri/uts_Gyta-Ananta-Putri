<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gyge’s K-Food Recipe</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #ff8cb3, #ffd6e0, #fff0f6);
            overflow-x: hidden;
            position: relative;
        }

        /* EMOJI BACKGROUND */
        .emoji-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .emoji {
            position: absolute;
            font-size: 70px;
            animation: float 18s ease-in-out infinite;
            opacity: 0.7;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-30px) rotate(10deg); }
            50% { transform: translateY(0) rotate(-10deg); }
            75% { transform: translateY(25px) rotate(5deg); }
        }

        /* NAVBAR */
        nav {
            width: 100%;
            background: #104f44;
            padding: 18px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.25);
            position: relative;
            z-index: 1000; /* penting! biar di atas */
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
        }

        nav ul {
            display: flex;
            gap: 25px;
            list-style: none;
            align-items: center;
            position: relative;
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
            color: #ffd6e0;
        }

        /* DROPDOWN FIX */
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
            color: #104f44;
            padding: 10px 18px;
            text-decoration: none;
            display: block;
            font-weight: 500;
        }

        .dropdown-content a:hover {
            background-color: #ffd6e0;
            color: #000;
        }

        .dropdown.show .dropdown-content {
            display: block;
        }

        /* MAIN */
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        .content-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 50px 70px;
            border-radius: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            max-width: 900px;
            text-align: center;
        }

        footer {
            background: #104f44;
            text-align: center;
            padding: 15px;
            color: #ffffff;
            font-size: 14px;
            box-shadow: 0 -3px 10px rgba(0,0,0,0.3);
        }

        footer span {
            font-weight: 600;
            color: #ffd6e0;
        }
    </style>
</head>
<body>
    <div class="emoji-bg">
        <span class="emoji" style="top:10%; left:8%;">🍜</span>
        <span class="emoji" style="top:25%; left:80%;">🍱</span>
        <span class="emoji" style="top:65%; left:15%;">🍙</span>
        <span class="emoji" style="top:75%; left:70%;">🍡</span>
    </div>

    <nav>
        <div class="brand">🍱 Gyge’s K-Food</div>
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
            @yield('content')
        </div>
    </div>

    <footer>
        © 2025 <span>Gyge’s K-Food Recipe</span> | All Rights Reserved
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
