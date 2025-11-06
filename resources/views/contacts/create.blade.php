@extends('layouts.app')

@section('content')
<div style="text-align:center;">
    <h2 style="color:#104f44; font-weight:700; font-size:28px; margin-bottom:25px;">
        💌 Kirim Pesan untuk Kami
    </h2>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div style="background:#d1fae5; color:#065f46; padding:10px 15px; border-radius:10px; margin-bottom:20px; display:inline-block;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contacts.store') }}" method="POST" 
          style="max-width:600px; margin:0 auto; text-align:left; background:rgba(255,255,255,0.95); padding:40px 50px; border-radius:25px; box-shadow:0 8px 20px rgba(0,0,0,0.15);">
        @csrf

        <div style="margin-bottom:18px;">
            <label style="font-weight:600; color:#104f44;">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}"
                style="width:100%; padding:10px 14px; margin-top:6px; border:2px solid #ffd6e0; border-radius:12px; outline:none; transition:0.3s;"
                placeholder="Masukkan nama kamu" required
                onfocus="this.style.borderColor='#ff8cb3';" onblur="this.style.borderColor='#ffd6e0';">
            @error('name')
                <p style="color:red; font-size:14px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:18px;">
            <label style="font-weight:600; color:#104f44;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                style="width:100%; padding:10px 14px; margin-top:6px; border:2px solid #ffd6e0; border-radius:12px; outline:none; transition:0.3s;"
                placeholder="Masukkan email aktif" required
                onfocus="this.style.borderColor='#ff8cb3';" onblur="this.style.borderColor='#ffd6e0';">
            @error('email')
                <p style="color:red; font-size:14px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:18px;">
            <label style="font-weight:600; color:#104f44;">Subjek</label>
            <input type="text" name="subject" value="{{ old('subject') }}"
                style="width:100%; padding:10px 14px; margin-top:6px; border:2px solid #ffd6e0; border-radius:12px; outline:none; transition:0.3s;"
                placeholder="Contoh: Saran resep baru 🍜"
                onfocus="this.style.borderColor='#ff8cb3';" onblur="this.style.borderColor='#ffd6e0';">
            @error('subject')
                <p style="color:red; font-size:14px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom:25px;">
            <label style="font-weight:600; color:#104f44;">Pesan</label>
            <textarea name="message" rows="5"
                style="width:100%; padding:12px 14px; margin-top:6px; border:2px solid #ffd6e0; border-radius:12px; outline:none; transition:0.3s; resize:none;"
                placeholder="Tulis pesan kamu di sini... 🍡" required
                onfocus="this.style.borderColor='#ff8cb3';" onblur="this.style.borderColor='#ffd6e0';">{{ old('message') }}</textarea>
            @error('message')
                <p style="color:red; font-size:14px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="text-align:center;">
            <button type="submit"
                style="background-color:#ff8cb3; border:none; color:white; padding:12px 40px; border-radius:30px; font-weight:600; font-size:16px; cursor:pointer; transition:0.3s;"
                onmouseover="this.style.backgroundColor='#ff6f91';" 
                onmouseout="this.style.backgroundColor='#ff8cb3';">
                Kirim Pesan 💖
            </button>
        </div>

        <div style="text-align:center; margin-top:25px;">
            <a href="{{ route('contacts.index') }}" 
               style="color:#104f44; text-decoration:none; font-weight:600;">
               ← Kembali ke daftar pesan
            </a>
        </div>
    </form>
</div>
@endsection
