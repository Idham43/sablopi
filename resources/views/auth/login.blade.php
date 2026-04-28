@extends('layouts.app')

@section('title', 'Oddi Design - Login')

@section('content')
{{-- Tidak perlu link Font Awesome di sini lagi karena sudah di app.blade.php --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> --}}

<style>
    @import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
    .register-link a {
        color: #000; 
        font-weight: bold; 
        text-decoration: none; /* Tambahkan ini */
    }
    .register-link a:hover {
        text-decoration: underline; /* Tambahkan ini */
    }
    :root {
        --dark-bg: #000000;
        --light-text: #ffffff;
        --border-color: #e0e0e0;
        --font-headline: 'Anton', sans-serif;
        --font-body: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }

    .login-container {
        max-width: 450px;
        margin: 50px auto;
        padding: 30px;
        border: 1px solid var(--border-color);
        background-color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .login-title {
        font-family: var(--font-headline);
        font-size: 2.2rem;
        font-weight: 400;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 25px;
        transform: skewX(-6deg);
    }
    .login-form .form-group {
        margin-bottom: 20px;
    }
    .login-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        font-family: var(--font-body);
        font-size: 0.9rem;
    }
    .login-form input[type="email"],
    .login-form input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border-color);
        box-sizing: border-box;
        font-family: var(--font-body);
        font-size: 1rem;
    }
    .login-form button {
        width: 100%;
        background-color: var(--dark-bg);
        color: var(--light-text);
        padding: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: bold;
        font-size: 1rem;
        text-transform: uppercase;
        margin-bottom: 20px; /* Tambahkan ini */
    }
    .login-form button:hover {
        background-color: #333;
    }
    /* Menampilkan pesan error validasi */
    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
        padding: .75rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: .25rem;
        font-size: 0.9rem;
    }
    .password-container {
        position: relative;
    }
    .password-container input {
        /* Sesuaikan padding-right jika ikon mata tidak berfungsi dengan baik */
        padding-right: 40px; /* Cukup 40px jika hanya ada ikon mata */
    }
    .toggle-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #777;
    }
    .register-link {
        /* position: relative; Hapus ini */
        /* z-index: 1; Hapus ini */
        text-align: center; /* Tambahkan ini jika belum ada */
    }
</style>

<div class="login-container">
    <h2 class="login-title">Login Akun</h2>

    @if ($errors->any())
        <div class="alert-danger">
            <ul> @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-container">
                <input id="password" type="password" name="password" required>
                <i class="fas fa-eye toggle-password"></i>
            </div>
        </div>

        <button type="submit">Login</button>
        
        <div class="register-link">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        </div>
    </form>
</div>

{{-- JAVASCRIPT BARU untuk toggle password --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.querySelector('.toggle-password');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        // ganti tipe input
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // ganti ikon mata
        this.classList.toggle('fa-eye-slash'); // Menggunakan fa-eye-slash dari Font Awesome
    });
});
</script>

@endsection