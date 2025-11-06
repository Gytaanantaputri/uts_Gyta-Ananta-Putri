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
      background-color: #ffe4ec; /* 🌸 pink lembut keseluruhan */
      color: #333;
    }

    /* ===== HEADER / NAV ===== */
    header {
      background-color: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 60px;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    header h1 {
      color: #2f4f4f; /* 🌿 hijau lumut */
      font-weight: 700;
      font-size: 1.8rem;
      letter-spacing: 1px;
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
      color: #2f4f4f;
      font-weight: 600;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #000;
    }

    /* ===== HERO SECTION ===== */
    .hero {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-around;
      padding: 60px 100px;
      min-height: 90vh;
      background: linear-gradient(to right, #ffe4ec 60%, #ffd6e1 40%); /* 🌸 gradasi pink */
    }

    .hero-text {
      flex: 1;
      min-width: 300px;
      padding: 20px;
    }

    .hero-text h2 {
      font-size: 2.6rem;
      color: #2f4f4f;
      margin-bottom: 15px;
    }

    .hero-text p {
      font-size: 1.1rem;
      color: #444;
      margin-bottom: 30px;
      max-width: 500px;
      line-height: 1.6;
    }

    .btn-group {
      display: flex;
      gap: 15px;
    }

    .btn {
      background-color: #2f4f4f; /* 🌿 hijau lumut */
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

    /* ===== FOTO BESAR ===== */
    .hero-image {
      flex: 1;
      min-width: 350px;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #ffe4ec; /* 🌸 background foto jadi pink */
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    .hero-image img {
      width: 90%;
      max-width: 500px;
      height: auto;
      border-radius: 20px;
      object-fit: cover;
      border: 6px solid #2f4f4f; /* 🌿 bingkai foto hijau lumut */
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      transition: transform 0.4s ease;
    }

    .hero-image img:hover {
      transform: scale(1.05);
    }

    /* ===== FOOTER ===== */
    footer {
      background-color: white;
      padding: 25px;
      text-align: center;
      color: #555;
      font-size: 0.9rem;
      margin-top: 50px;
      box-shadow: 0 -4px 10px rgba(0,0,0,0.05);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 900px) {
      .hero {
        flex-direction: column;
        padding: 40px 20px;
        background: #ffe4ec;
      }

      .hero-image {
        margin-top: 40px;
        padding: 20px;
      }

      .hero-image img {
        max-width: 350px;
      }

      .hero-text {
        text-align: center;
      }

      .hero-text h2 {
        font-size: 2.2rem;
      }

      .btn-group {
        justify-content: center;
      }
    }
  </style>
</head>
<body>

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
        Selamat datang di <strong>Gyge’s Korean Meal</strong> 💕 — menghadirkan kelezatan Korea  
        dengan sentuhan lembut dan penuh kasih. Temukan resep autentik, inspirasi makanan sehat,  
        dan kehangatan setiap hidangan seperti di rumah sendiri.
      </p>

      <div class="btn-group">
        <a href="/recipes" class="btn">🍱 Explore Recipes</a>
        <a href="/dashboard" class="btn">📂 Login ke Dashboard</a>
      </div>
    </div>

    <div class="hero-image">
      <!-- 💡 Ganti nama foto sesuai file kamu -->
      <img src="{{ asset('img/gyta.jpg') }}" alt="Foto Gyta Ananta Putri">
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    &copy; 2025 Gyge’s Korean Meal — Crafted with 💖 by Gyta Ananta Putri
  </footer>

</body>
</html>
