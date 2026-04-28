@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
{{-- Tidak perlu link Font Awesome di sini lagi karena sudah di app.blade.php --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> --}}

<style>
    @import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
    :root {
        --dark-bg: #000000; --light-text: #ffffff; --border-color: #e0e0e0;
        --font-headline: 'Anton', sans-serif; --font-body: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }
    .password-container {
        max-width: 500px; margin: 50px auto; padding: 30px;
        border: 1px solid var(--border-color); background-color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .password-title {
        font-family: var(--font-headline); font-size: 2.2rem; font-weight: 400;
        text-transform: uppercase; text-align: center; margin-bottom: 25px;
        transform: skewX(-6deg);
    }
    .password-form .form-group { margin-bottom: 20px; }
    .password-form label {
        display: block; margin-bottom: 8px; font-weight: bold;
        font-family: var(--font-body); font-size: 0.9rem;
    }
    .password-form input[type="password"] {
        width: 100%; padding: 12px; border: 1px solid var(--border-color);
        box-sizing: border-box; font-family: var(--font-body); font-size: 1rem;
    }
    .password-form button {
        width: 100%; background-color: var(--dark-bg); color: var(--light-text);
        padding: 12px; border: none; cursor: pointer; transition: all 0.3s;
        font-weight: bold; font-size: 1rem; text-transform: uppercase;
    }
    .password-form button:hover { background-color: #333; }
    .alert-success {
        color: #155724; background-color: #d4edda; border-color: #c3e6cb;
        padding: .75rem 1.25rem; margin-bottom: 1rem; border: 1px solid transparent;
        border-radius: .25rem; font-size: 0.9rem;
    }
    .alert-danger {
        color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;
        padding: .75rem 1.25rem; margin-bottom: 1rem; border: 1px solid transparent;
        border-radius: .25rem; font-size: 0.9rem; list-style: none;
        padding-left: 1.25rem;
    }
    .input-password-container { /* Untuk ikon mata */
        position: relative;
    }
    .input-password-container input {
        padding-right: 40px; /* Ruang untuk ikon */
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

<div class="password-container">
    <h2 class="password-title">Ganti Password</h2>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <ul class="alert-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="password-form">
        @csrf

        <div class="form-group">
            <label for="current_password">Password Saat Ini</label>
            <div class="input-password-container">
                <input id="current_password" type="password" name="current_password" required autofocus>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>
            <div class="input-password-container">
                <input id="password" type="password" name="password" required>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <div class="input-password-container">
                <input id="password_confirmation" type="password" name="password_confirmation" required>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>
        </div>
        
        <button type="submit">Ganti Password</button>
    </form>
</div>

{{-- JAVASCRIPT untuk toggle SEMUA password --}}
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