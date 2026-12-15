@extends('layout')

@section('title', 'Masuk akun')

@section('body')
<section class="slim">
    <div class="over">AKSES SEKOLAH</div>
    <h1>Masuk akun</h1>
    <p>Gunakan akun operator atau NIS siswa.</p>

    <form method="POST" action="{{ route('login.process') }}">
        @csrf

        <label for="username">
            Username atau NIS
            <input id="username"
                   name="username"
                   type="text"
                   value="{{ old('username') }}"
                   autocomplete="username"
                   required>
        </label>

        <label for="password">
            Kata sandi
            <input id="password"
                   name="password"
                   type="password"
                   autocomplete="current-password"
                   required>
        </label>

        <button type="submit">Masuk</button>
    </form>
</section>
@endsection