@extends('layouts.app')

@section('title', 'Profil Pengguna - Oddi Design')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');

    :root {
        --dark-bg: #000000;
        --light-text: #ffffff;
        --border-color: #e0e0e0;
        --font-headline: 'Anton', sans-serif;
        --font-body: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    .profil-container {
        max-width: 600px;
        margin: 50px auto;
        padding: 30px;
        border: 1px solid var(--border-color);
        background-color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .profil-title {
        font-family: var(--font-headline);
        font-size: 2.2rem;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 25px;
        transform: skewX(-6deg);
    }

    .profil-data p,
    .profil-data label {
        font-family: var(--font-body);
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    .profil-actions {
        margin-top: 30px;
        text-align: center;
    }

    .profil-actions button,
    .profil-actions a {
        background-color: var(--dark-bg);
        color: var(--light-text);
        padding: 10px 20px;
        border: none;
        font-weight: bold;
        text-transform: uppercase;
        text-decoration: none;
        cursor: pointer;
        transition: 0.3s;
        margin: 0 5px;
        display: inline-block; /* Agar tombol/link sejajar */
    }

    .profil-actions button:hover,
    .profil-actions a:hover {
        background-color: #333;
    }

    input[type="text"],
    input[type="email"] /* Tambahkan jika ada input email di masa depan */ {
        width: 100%;
        padding: 8px;
        margin-top: 4px;
        margin-bottom: 10px;
        border: 1px solid var(--border-color);
        box-sizing: border-box; /* Penting agar padding tidak melebarkan input */
    }

    /* Styling untuk pesan error validasi Laravel */
    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
        padding: .75rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: .25rem;
        font-size: 0.9rem;
        list-style: none; /* Hilangkan bullet point */
        padding-left: 1.25rem; /* Tambahkan sedikit padding kiri untuk estetika */
    }
</style>

<div class="profil-container">
    <h2 class="profil-title">Profil Pengguna</h2>

    {{-- Pesan sukses dari session --}}
    @if(session('success'))
        <p style="color: green; font-weight:bold; text-align: center;">{{ session('success') }}</p>
    @endif

    {{-- Pesan error validasi dari Laravel --}}
    @if ($errors->any())
        <ul class="alert-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @php
        $edit = request()->query('edit') === 'true';
        $user = Auth::user();
    @endphp

    @if ($edit)
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            {{-- Menggunakan @method('PUT') jika Anda ingin mengikuti RESTful convention,
                 tapi POST juga bisa untuk update --}}
            {{-- @method('PUT') --}}

            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>

            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}">
            
            <label>Nomor Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon', $user->telepon) }}" required>
            
            <div class="profil-actions">
                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('profil') }}">Batal</a> {{-- Menggunakan route() --}}
            </div>
        </form>
    @else
        <div class="profil-data">
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Alamat:</strong> {{ $user->alamat ?? 'Belum diisi' }}</p>
            <p><strong>Telepon:</strong> {{ $user->telepon ?? 'Belum diisi' }}</p>
        </div>
        <div class="profil-actions">
            <a href="{{ route('profil', ['edit' => 'true']) }}">Edit Profil</a> {{-- Menggunakan route() --}}
            {{-- Tambahkan link Ganti Password di sini juga untuk akses cepat --}}
            <a href="{{ route('password.edit') }}">Ganti Password</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    @endif
</div>
@endsection