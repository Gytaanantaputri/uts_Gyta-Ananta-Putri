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

        /* 🌶 BACKGROUND HOT RED GRADIENT + FOTO SAMAR */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: 
                linear-gradient(145deg, rgba(179, 0, 0, 0.85), rgba(255, 26, 26, 0.85), rgba(128, 0, 0, 0.85)),
                url("/img/pasar korea.jpg") center/cover no-repeat;
            overflow-x: hidden;
            position: relative;
            background-attachment: fixed;
        }

        /* 🍱 EMOJI BACKGROUND MENGAMBANG - dibuat lebih kecil & lebih banyak */
        .emoji-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .emoji {
            position: absolute;
            font-size: 45px; /* 🔥 lebih kecil dari sebelumnya */
            opacity: 0.6;
            animation: float 22s ease-in-out infinite;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.25));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(10deg); }
            50% { transform: translateY(0) rotate(-10deg); }
            75% { transform: translateY(15px) rotate(5deg); }
        }

        /* NAVBAR */
        nav {
            width: 100%;
            background: rgba(60, 0, 0, 0.9);
            padding: 18px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.4);
            position: relative;
            z-index: 1000;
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

        /* DROPDOWN */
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

        /* MAIN CONTENT */
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        /* 💭 Background putih jadi lebih samar */
        .content-box {
            background: rgba(255, 255, 255, 0.75); /* dari 0.9 ke 0.75 agar lebih transparan */
            padding: 50px 70px;
            border-radius: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            max-width: 900px;
            text-align: center;
            animation: fadeIn 1.2s ease-in-out;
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
        }

        footer span {
            font-weight: 600;
            color: #ffb3b3;
        }
    </style>
</head>

<body>
    <div class="emoji-bg">
        <!-- 🌈 Lebih banyak emoji makanan & minuman Korea -->
        <span class="emoji" style="top:5%; left:8%;">🍜</span>
        <span class="emoji" style="top:15%; left:25%;">🥢</span>
        <span class="emoji" style="top:35%; left:70%;">🍙</span>
        <span class="emoji" style="top:50%; left:40%;">🍡</span>
        <span class="emoji" style="top:75%; left:10%;">🍶</span>
        <span class="emoji" style="top:20%; left:85%;">🍱</span>
        <span class="emoji" style="top:65%; left:60%;">🍥</span>
        <span class="emoji" style="top:80%; left:45%;">🍢</span>
        <span class="emoji" style="top:10%; left:55%;">🥟</span>
        <span class="emoji" style="top:30%; left:15%;">🍧</span>
        <span class="emoji" style="top:60%; left:85%;">🥠</span>
        <span class="emoji" style="top:85%; left:75%;">🥮</span>
        <span class="emoji" style="top:25%; left:45%;">🍵</span>
        <span class="emoji" style="top:40%; left:90%;">🧋</span>
        <span class="emoji" style="top:70%; left:25%;">🍛</span>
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
            @yield('content')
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
