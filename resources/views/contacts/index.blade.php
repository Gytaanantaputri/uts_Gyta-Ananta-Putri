@extends('layouts.app')

@section('content')
<div class="main">
    <div class="content-box" style="background: rgba(255, 255, 255, 0.95); padding: 40px 60px; border-radius: 30px; box-shadow: 0 10px 25px rgba(236, 235, 235, 1); text-align:center;">

        <h2 style="font-size: 28px; font-weight: 700; color: #931616ff; margin-bottom: 25px;">
             Daftar Pesan Masuk
        </h2>

        {{-- Tombol tambah pesan --}}
        <div style="margin-bottom: 25px;">
            <a href="{{ route('contacts.create') }}" 
               style="background-color: #931616ff; color: white; padding: 10px 20px; border-radius: 25px; font-weight: 600; text-decoration: none; transition: 0.3s;">
                 + Kirim Pesan Baru
            </a>
        </div>

        {{-- Jika ada pesan sukses --}}
        @if(session('success'))
            <div style="background-color:#d1fae5; color:#065f46; padding:10px; border-radius:8px; margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Jika belum ada pesan --}}
        @if ($contacts->isEmpty())
            <p style="color:#333; font-size:17px;">Belum ada pesan masuk </p>
        @else
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background-color:#931616ff; color:white;">
                        <th style="padding:10px 8px;">No</th>
                        <th style="padding:10px 8px;">Nama</th>
                        <th style="padding:10px 8px;">Email</th>
                        <th style="padding:10px 8px;">Subjek</th>
                        <th style="padding:10px 8px;">Pesan</th>
                        <th style="padding:10px 8px;">Tanggal</th>
                        <th style="padding:10px 8px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contacts as $index => $contact)
                    <tr style="border-bottom:1px solid #ccc;">
                        <td style="padding:10px 8px;">{{ $index + 1 }}</td>
                        <td style="padding:10px 8px;">{{ $contact->name }}</td>
                        <td style="padding:10px 8px;">{{ $contact->email }}</td>
                        <td style="padding:10px 8px;">{{ $contact->subject ?? '-' }}</td>
                        <td style="padding:10px 8px;">{{ $contact->message }}</td>
                        <td style="padding:10px 8px;">{{ $contact->created_at->format('d M Y') }}</td>
                        <td style="padding:10px 8px;">
                            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus pesan ini? 🗑️')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background-color:#931616ff; border:none; color:#ffff; padding:6px 12px; border-radius:6px; cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>
</div>
@endsection
