<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🍜 Gyge’s Korean Meal</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    /* ===== GLOBAL STYLE ===== */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ff1e1e, #b30000, #ff4b5c);
      color: #333;
      overflow-y: auto; /* ✅ bisa scroll */
      position: relative;
      min-height: 100vh;
    }

    /* 🌸 Emoji mengambang samar */
    .emoji {
      position: absolute;
      font-size: 60px;
      opacity: 0.25; /* sedikit lebih terlihat tapi tetap samar */
      animation: float 18s ease-in-out infinite;
      user-select: none;
      z-index: 1;
      filter: blur(0.3px);
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-40px) rotate(15deg); }
    }

    .emoji1 { top: 10%; left: 15%; animation-delay: 0s; }
    .emoji2 { top: 35%; left: 80%; animation-delay: 2s; }
    .emoji3 { top: 60%; left: 10%; animation-delay: 4s; }
    .emoji4 { top: 20%; left: 50%; animation-delay: 1s; }
    .emoji5 { top: 75%; left: 85%; animation-delay: 3s; }
    .emoji6 { top: 50%; left: 35%; animation-delay: 5s; }

    /* ☁️ Awan Jepang */
    .awan {
      position: absolute;
      bottom: 0;
      width: 100%;
      opacity: 0.3;
      z-index: 0;
    }

    /* ===== HEADER / NAV ===== */
    header {
      background: linear-gradient(135deg, #4b0000, #660000, #7a0000); /* ❤️‍🔥 merah hati pekat gelap */
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 60px;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    header h1 {
      color: #fff; 
      font-weight: 700;
      font-size: 1.8rem;
      letter-spacing: 1px;
      text-shadow: 0 3px 10px rgba(0,0,0,0.4);
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 30px;
      margin: 0;
      padding: 0;
    }

    nav a {
      text-decoration: none;
      color: #fff;
      font-weight: 600;
      transition: color 0.3s;
      text-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }

    nav a:hover {
      color: #ffd6d6;
    }

    /* ===== HERO SECTION ===== */
    .hero {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-around;
      padding: 60px 100px;
      min-height: 90vh;
      position: relative;
      z-index: 2;
    }

    .hero-text {
      flex: 1;
      min-width: 300px;
      padding: 20px;
      margin-top: -40px;
    }

    .hero-text h2 {
      font-size: 2.6rem;
      color: #fff;
      font-weight: 700;
      margin-bottom: 15px;
      text-shadow: 0 3px 12px rgba(0,0,0,0.6);
    }

    .hero-text p {
      font-size: 1.1rem;
      color: #fdfdfd;
      margin-bottom: 30px;
      max-width: 500px;
      line-height: 1.6;
      text-shadow: 0 2px 8px rgba(0,0,0,0.5);
    }

    .btn-group {
      display: flex;
      gap: 15px;
    }

    .btn {
      background-color: #2f4f4f;
      color: white;
      padding: 12px 25px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn:hover {
      background-color: #1e2f2f;
      transform: translateY(-3px);
      box-shadow: 0 5px 12px rgba(0,0,0,0.2);
    }

    /* ===== FOTO ===== */
    .hero-image {
      flex: 1;
      min-width: 350px;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: rgba(255,255,255,0.2);
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    .hero-image img {
      width: 90%;
      max-width: 480px;
      border-radius: 20px;
      object-fit: cover;
      border: 6px solid #fff;
      box-shadow: 0 8px 25px rgba(0,0,0,0.25);
      transition: transform 0.4s ease;
    }

    .hero-image img:hover {
      transform: scale(1.05);
    }

    /* ===== FOOTER ===== */
    footer {
      background: linear-gradient(135deg, #4b0000, #660000, #7a0000); /* ❤️‍🔥 sama seperti navbar */
      padding: 25px;
      text-align: center;
      color: #fff;
      font-size: 0.9rem;
      margin-top: 50px;
      box-shadow: 0 -4px 10px rgba(0,0,0,0.25);
      position: relative;
      z-index: 2;
      text-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 900px) {
      .hero {
        flex-direction: column;
        padding: 40px 20px;
      }

      .hero-image {
        margin-top: 40px;
      }

      .hero-image img {
        max-width: 350px;
      }

      .hero-text {
        text-align: center;
        margin-top: 0;
      }

      .btn-group {
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <!-- 🌸 Emoji Background -->
  <div class="emoji emoji1">🍜</div>
  <div class="emoji emoji2">🍡</div>
  <div class="emoji emoji3">🍶</div>
  <div class="emoji emoji4">🔥</div>
  <div class="emoji emoji5">🍢</div>
  <div class="emoji emoji6">🍙</div>

  <!-- ☁️ Awan Jepang -->
  <img src="{{ asset('img/korean-theme.jpg') }}" alt="Awan Jepang" class="awan">

  <!-- ===== HEADER ===== -->
  <header>
    <h1>🍜 Gyge’s Korean Meal</h1>
    <nav>
      <ul>
        <li><a href="/dashboard">Home</a></li>
        <li><a href="/recipes">Recipes</a></li>
        <li><a href="/categories">Categories</a></li>
        <li><a href="/favorites">Favorites</a></li>
        <li><a href="/profile">Profile</a></li>
      </ul>
    </nav>
  </header>

  <!-- ===== HERO SECTION ===== -->
  <section class="hero">
    <div class="hero-text">
      <h2>Gyta Ananta Putri</h2>
      <p>
        Selamat datang di <strong>Gyge’s Korean Meal</strong>   menghadirkan kelezatan Korea  
        dengan sentuhan lembut dan penuh kasih. Temukan resep autentik, inspirasi makanan sehat,  
        dan kehangatan setiap hidangan seperti di rumah sendiri.
      </p>

      <div class="btn-group">
        <a href="/recipes" class="btn">🍱 Explore Recipes</a>
        <a href="/dashboard" class="btn">📂 Login ke Dashboard</a>
      </div>
    </div>

    <div class="hero-image">
      <img src="{{ asset('img/gyta.jpg') }}" alt="Foto Gyta Ananta Putri">
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    &copy; 2025 Gyge’s Korean Meal — Crafted with by Gyta Ananta Putri
  </footer>

</body>
</html>
