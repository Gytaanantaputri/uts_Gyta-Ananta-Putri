@extends('layouts.app')

@section('content')
<div class="flex justify-center py-12 bg-gradient-to-b from-pink-50 to-pink-100 min-h-screen">
    <div class="bg-white/90 shadow-xl rounded-3xl p-10 w-full max-w-3xl text-center backdrop-blur-md border border-pink-100">
        
{{-- Foto Profil --}}
<div style="display: flex; justify-content: center; align-items: center; margin-bottom: 25px;">
    <div style="
        width: 150px;
        height: 190px;
        border-radius: 12px;
        overflow: hidden;
        border: 3px solid #850234ff;
        box-shadow: 0 4px 12px rgba(255, 182, 193, 0.4);
        background: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
    ">
        <img src="{{ asset('img/gyta.jpg') }}" 
             alt="Foto Gyta"
             style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 8px;
             ">
    </div>
</div>




        {{-- Nama dan Bio --}}
        <h2 class="text-3xl font-extrabold text-pink-700 mb-1 drop-shadow-sm">Gyta Ananta Putri </h2>
        <p class="text-gray-500 text-lg mb-8 italic">Mahasiswi | Pecinta Makanan Korea 🍱</p>

        {{-- Info Detail --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
            <div class="bg-pink-50/70 p-5 rounded-2xl shadow-sm border border-pink-100">
                <h3 class="font-semibold text-pink-700 mb-1">📧 Email</h3>
                <p class="text-gray-700">gytaanantaputri@gmail.com</p>
            </div>

            <div class="bg-pink-50/70 p-5 rounded-2xl shadow-sm border border-pink-100">
                <h3 class="font-semibold text-pink-700 mb-1">📞 Nomor Telepon</h3>
                <p class="text-gray-700">+62 812-3456-7890</p>
            </div>

            <div class="bg-pink-50/70 p-5 rounded-2xl shadow-sm border border-pink-100 md:col-span-2">
                <h3 class="font-semibold text-pink-700 mb-1">🏡 Alamat</h3>
                <p class="text-gray-700">Jl. Seberida, Indragiri Hulu, Riau, Indonesia</p>
            </div>

            <div class="bg-pink-50/70 p-5 rounded-2xl shadow-sm border border-pink-100 md:col-span-2">
                <h3 class="font-semibold text-pink-700 mb-1">💬 Tentang Saya</h3>
                <p class="text-gray-700 leading-relaxed">
                    Hai saya Gyta, saya suka banget makanan Korea seperti tteokbokki, bibimbap, dan kimbap 🍙  
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
