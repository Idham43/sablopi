@extends('layouts.app')

@section('title', 'Oddi Design - Daftar')

@section('content')
{{-- Tidak perlu link Font Awesome di sini lagi karena sudah di app.blade.php --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> --}}

<style>
    @import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
    :root {
        --dark-bg: #000000; --light-text: #ffffff; --border-color: #e0e0e0;
        --font-headline: 'Anton', sans-serif; --font-body: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }
    .register-container {
        max-width: 450px; margin: 50px auto; padding: 30px;
        border: 1px solid var(--border-color); background-color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .register-title {
        font-family: var(--font-headline); font-size: 2.2rem; font-weight: 400;
        text-transform: uppercase; text-align: center; margin-bottom: 25px;
        transform: skewX(-6deg);
    }
    .register-form .form-group { margin-bottom: 20px; }
    .register-form label {
        display: block; margin-bottom: 8px; font-weight: bold;
        font-family: var(--font-body); font-size: 0.9rem;
    }
    .register-form input {
        width: 100%; padding: 12px; border: 1px solid var(--border-color);
        box-sizing: border-box; font-family: var(--font-body); font-size: 1rem;
    }
    .register-form button {
        width: 100%; background-color: var(--dark-bg); color: var(--light-text);
        padding: 12px; border: none; cursor: pointer; transition: all 0.3s;
        font-weight: bold; font-size: 1rem; text-transform: uppercase;
        margin-bottom: 20px; /* Tambahkan ini */
    }
    .register-form button:hover { background-color: #333; }
    .login-link { 
        text-align: center; 
        /* margin-top: 20px; Hapus ini jika sudah ada margin-bottom di tombol */
        font-size: 0.9rem; 
    }
    .login-link a { color: var(--dark-bg); font-weight: bold; text-decoration: none; }
    .login-link a:hover { text-decoration: underline; }
    .alert-danger {
        color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;
        padding: .75rem 1.25rem; margin-bottom: 1rem; border: 1px solid transparent;
        border-radius: .25rem; font-size: 0.9rem; list-style: none;
    }
    .password-container {
        position: relative;
    }
    .password-container input {
        padding-right: 40px;
    }
    .toggle-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #777;
    }
</style>
<div class="register-container">
    <h2 class="register-title">Buat Akun Baru</h2>
    @if ($errors->any()) <ul class="alert-danger"> @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach </ul> @endif

    <form method="POST" action="{{ route('register') }}" class="register-form">
        @csrf
        <div class="form-group">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat Lengkap</label>
            <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" required>
        </div>
        <div class="form-group">
            <label for="telepon">Nomor Telepon / WhatsApp</label>
            <input id="telepon" type="text" name="telepon" value="{{ old('telepon') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-container">
                <input id="password" type="password" name="password" required>
                <i class="fa-solid fa-eye toggle-password"></i> 
            </div>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <div class="password-container">
                <input id="password_confirmation" type="password" name="password_confirmation" required>
                <i class="fa-solid fa-eye toggle-password"></i> 
            </div>
        </div>
        
        <button type="submit">Daftar</button>
        <div class="login-link">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
        </div>
    </form>
</div>

{{-- JAVASCRIPT BARU untuk toggle SEMUA password --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const togglePasswordIcons = document.querySelectorAll('.toggle-password');

    togglePasswordIcons.forEach(icon => {
        icon.addEventListener('click', function () {
            const passwordField = this.previousElementSibling;
            
            // ganti tipe input
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
            // ganti ikon mata
            this.classList.toggle('fa-eye-slash');
        });
    });
});
</script>
@endsection