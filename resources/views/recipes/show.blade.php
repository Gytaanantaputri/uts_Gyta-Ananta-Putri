@extends('layouts.app')

@section('content')
<style>
body {
    overflow-y: auto; /* agar bisa discroll */
}

/* ===== Container Utama ===== */
.recipe-detail-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #931616ff 0%, #ffe6f0 50%, #fff0f6 100%);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 60px 20px;
    background-image: 
        url('https://cdn-icons-png.flaticon.com/512/3170/3170733.png'),
        url('https://cdn-icons-png.flaticon.com/512/1046/1046869.png'),
        url('https://cdn-icons-png.flaticon.com/512/1046/1046784.png'),
        url('https://cdn-icons-png.flaticon.com/512/706/706164.png');
    background-repeat: no-repeat;
    background-size: 70px, 90px, 80px, 75px;
    background-position: 5% 10%, 90% 15%, 10% 85%, 85% 90%;
    animation: floatEmojis 6s ease-in-out infinite alternate;
}

/* Animasi lembut emoji */
@keyframes floatEmojis {
    from { background-position: 5% 10%, 90% 15%, 10% 85%, 85% 90%; }
    to { background-position: 5% 8%, 90% 18%, 10% 88%, 85% 93%; }
}

/* ===== Card Detail Resep ===== */
.recipe-detail {
    max-width: 800px;
    width: 100%;
    background: #fff4f8;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    padding: 40px 45px;
    color: #333;
    text-align: justify;
    transition: all 0.3s ease;
}

.recipe-detail:hover {
    transform: translateY(-2px);
}

/* ===== Judul ===== */
.recipe-detail h2 {
    font-size: 30px;
    color: #931616ff;
    font-weight: 800;
    margin-bottom: 20px;
    text-align: center;
}

/* ===== Isi Teks Resep ===== */
.recipe-detail p {
    line-height: 1.5; /* lebih rapat tapi tetap nyaman dibaca */
    font-size: 16px;
    color: #333;
    text-align: justify;
    white-space: pre-line;
    margin-bottom: 15px;
}

/* ===== Tombol Back ===== */
.recipe-detail .back {
    display: inline-block;
    margin-top: 20px;
    color: #931616ff;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.recipe-detail .back:hover {
    color: #931616ff;
    text-decoration: underline;
}

/* ===== Responsif ===== */
@media (max-width: 768px) {
    .recipe-detail {
        padding: 30px;
    }

    .recipe-detail h2 {
        font-size: 24px;
    }
}
</style>

<div class="recipe-detail-container">
    <div class="recipe-detail">
        <h2>🍱 {{ $recipe->name }}</h2>
        <p>{!! nl2br(e($recipe->description)) !!}</p>

        <a href="{{ route('recipes.index') }}" class="back">⬅ Kembali ke Daftar Resep</a>
    </div>
</div>
@endsection
