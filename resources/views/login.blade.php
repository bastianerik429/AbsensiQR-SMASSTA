<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login GerbangSiswa</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #edf5f1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px #00000012;
        }

        h1 {
            color: #14532d;
            margin-bottom: 8px;
        }

        p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-top: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 24px;
            background: #166534;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #14532d;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }
        .login-box {
        max-width: 1000px;
        padding: clamp(24px, 4vw, 66px);
    }

    .over {
        color: #34765a;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.15em;
    }

    @media (min-width: 768px) {
        .login-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 48px;
            align-content: center;
            min-height: 55vh;
        }

        .login-box > * {
            grid-column: 1;
        }

        .login-box > form {
            grid-column: 2;
            grid-row: 1 / 4;
            align-self: center;
        }
    }
    body {
        --lebar-sidebar: clamp(232px, 18.65vw, 280px);
        --jarak: clamp(22px, 2.6vw, 48px);
        display: block;
        padding: var(--jarak);
        padding-left: calc(var(--lebar-sidebar) + var(--jarak));
        background: #f9f9f4;
    }

    .sidebar-sekolah {
        position: fixed;
        inset: 0 auto 0 0;
        width: var(--lebar-sidebar);
        display: flex;
        flex-direction: column;
        padding: 34px 18px 21px;
        overflow-y: auto;
        color: white;
        background: linear-gradient(115deg, #103d28, #0d3925);
    }

    .sidebar-sekolah .identity {
        text-align: center;
        padding-bottom: 22px;
        border-bottom: 1px solid #ffffff24;
    }

    .sidebar-sekolah .identity strong {
        color: #ead58f;
        font-size: 17px;
        line-height: 1.35;
    }

    .sidebar-sekolah .identity p {
        margin: 4px 0 0;
        color: #bad2c4;
        font-size: 13px;
    }

    .sidebar-sekolah nav {
        display: grid;
        gap: 4px;
        padding-top: 18px;
    }

    .sidebar-sekolah nav a {
        position: relative;
        display: block;
        padding: 10px;
        border-radius: 7px;
        color: white;
        text-decoration: none;
    }

    .sidebar-sekolah nav a:hover,
    .sidebar-sekolah nav a[aria-current="page"] {
        background: #ffffff1c;
    }

    .sidebar-sekolah nav a[aria-current="page"]::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 -18px;
        width: 4px;
        background: #ead58f;
    }

    .login-box {
        max-width: none;
    }

    @media (max-width: 767px) {
        body {
            padding: 0;
        }

        .sidebar-sekolah {
            position: static;
            width: 100%;
            padding: 18px;
        }

        .login-box {
            width: auto;
            margin: 16px;
        }
    }
</style>
    <link rel="stylesheet"
          href="{{ asset('css/navigasi.css') }}">

</head>

<body>

<aside class="sidebar-sekolah">
    <div class="identity">
    <img src="{{ asset('assets/logo.webp') }}"
         alt="Logo SMAN 1 Sungai Tabuk"
         width="90" height="90"
         style="display: block; margin: 0 auto 12px; border-radius: 50%; border: 1px solid #709251;">
        <strong>GERBANG SISWA<br>SMAN 1 SUNGAI TABUK</strong>
        <p>Portal Presensi &amp; Kehadiran</p>
    </div>

    <nav aria-label="Navigasi utama">
        <a href="{{ route('monitoring.index') }}">Pantauan Keluarga</a>
        <a href="{{ url()->current() }}" aria-current="page">Masuk Akun</a>
        <details style="padding: 10px; color: white;">
        <summary style="cursor: pointer;">Informasi Sekolah</summary>
        <p style="color: white;">
            <strong>SMAN 1 Sungai Tabuk</strong><br>
            Kabupaten Banjar, Kalimantan Selatan<br>
            NPSN: 30300242 · Akreditasi: A
        </p>
    </details>

    <details style="padding: 10px; color: white;">
        <summary style="cursor: pointer;">Bantuan</summary>
        <p style="color: white;">
            Pilih <strong>Pantauan Keluarga</strong>, lalu masukkan
            nama lengkap siswa dan PIN keluarga dari operator sekolah.
        </p>
    </details>
</nav>
    <div style="margin-top: 16px; border-top: 1px solid #ffffff24; padding-top: 14px; text-align: center; color: #bad2c4;">
        <details style="margin-bottom: 12px; color: white;">
    <summary style="cursor: pointer;">Waktu WITA</summary>
    <time id="jam-wita"></time>
</details>

<script>
    const jamWita = document.getElementById('jam-wita');
    const formatWita = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Makassar',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    });

    function tampilkanJamWita() {
        jamWita.textContent = formatWita.format(new Date());
    }

    tampilkanJamWita();
    setInterval(tampilkanJamWita, 1000);
</script>

<small>NPSN: 30300242 &nbsp; | &nbsp; Akreditasi: A</small>
    </div>
</aside>

<div class="login-box">

<div class="over">AKSES SEKOLAH</div>
    <h1>Masuk akun</h1>
    <p>Gunakan akun operator atau NIS siswa.</p>

    @if ($errors->any())
        <div class="error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}"
          method="POST">

        @csrf

        <label for="username">Username atau NIS</label>

        <input
            id="username"
            type="text"
            name="username"
            placeholder="Masukkan username atau NIS"
            value="{{ old('username') }}"
            autocomplete="username"
            required
        >

        <label for="password">Kata Sandi</label>

        <input
            id="password"
            type="password"
            name="password"
            placeholder="Masukkan kata sandi"
            autocomplete="current-password"
            required
        >

        <button type="submit">
            Masuk
        </button>

</form>
</div>
<footer style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; padding: 12px 16px; color: #50574f; font-size: 13px;">
    <span>Waktu Indonesia Tengah (WITA)</span>
    <span>Gerbang Siswa © {{ now()->year }} SMAN 1 Sungai Tabuk</span>
</footer>
</body>
</html>