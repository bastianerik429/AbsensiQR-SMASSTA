<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Gerbang Siswa') · SMAN 1 Sungai Tabuk</title>

    <link rel="icon" href="{{ asset('assets/logo.webp') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sekolah.css') }}">
    @stack('styles')

    <script src="{{ asset('assets/portal.js') }}" defer></script>
</head>
<body>
    <aside>
        <div class="identity">
            <a href="{{ route('monitoring.index') }}" class="school">
                <img src="{{ asset('assets/logo.webp') }}" alt="Logo SMAN 1 Sungai Tabuk">
                <strong>GERBANG SISWA<br>SMAN 1 SUNGAI TABUK</strong>
            </a>

            <span>Portal Presensi &amp; Kehadiran</span>

            <button type="button" id="toggle" aria-label="Menu navigasi"
                    aria-controls="navigation" aria-expanded="false">
                <i class="menu" aria-hidden="true"></i>
            </button>
        </div>

        <nav id="navigation" aria-label="Navigasi utama">
            <a href="{{ route('monitoring.index') }}"
               @if (request()->routeIs('monitoring.*')) aria-current="page" @endif>
                <i class="house"></i>Pantauan Keluarga
            </a>
            <a href="{{ route('monitoring.index') }}#cek">
                <i class="circle-check-big"></i>Cek Kehadiran
            </a>
            <a href="{{ route('monitoring.index') }}#catatan">
                <i class="calendar"></i>Catatan Gerbang
            </a>

            @auth
                @if (auth()->user()->isOperator())
                    <a href="{{ route('operator.dashboard') }}"
                       @if (request()->routeIs('operator.dashboard')) aria-current="page" @endif>
                        <i class="users"></i>Operator
                    </a>
                    <a href="{{ route('operator.laporan') }}"
                       @if (request()->routeIs('operator.laporan')) aria-current="page" @endif>
                        <i class="calendar"></i>Laporan Disiplin
                    </a>
                    <a href="{{ url('/operator/scanner') }}"
                       @if (request()->is('operator/scanner')) aria-current="page" @endif>
                        <i class="scan-line"></i>Scanner
                    </a>
                @elseif (auth()->user()->isSiswa())
                    <a href="{{ route('siswa.kartu') }}"
                       @if (request()->routeIs('siswa.kartu')) aria-current="page" @endif>
                        <i class="qr-code"></i>Kartu saya
                    </a>
                @endif
            @else
                <a href="{{ url('/login') }}"
                   @if (request()->is('login')) aria-current="page" @endif>
                    <i class="user"></i>Masuk Akun
                </a>
            @endauth

            <button type="button" data-panel="school-info">
                <i class="info-icon"></i>Informasi Sekolah
            </button>
            <button type="button" data-panel="help">
                <i class="circle-help"></i>Bantuan
            </button>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="log-out"></i>Keluar akun</button>
                </form>
            @endauth
        </nav>

        <div class="zone">
            <details>
                <summary>
                    <i class="clock"></i>Waktu WITA<i class="chevron-down"></i>
                </summary>
                <time id="local-time"></time>
            </details>
            <small>NPSN: 30300242 &nbsp; | &nbsp; Akreditasi: A</small>
        </div>
    </aside>

    <div class="page">
        <main>
            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            @yield('body')
        </main>

        <footer>
            <span><i class="clock"></i>Waktu Indonesia Tengah (WITA)</span>
            <span>Gerbang Siswa © {{ now()->year }} SMAN 1 Sungai Tabuk</span>
        </footer>
    </div>

    <dialog id="school-info" aria-label="Informasi sekolah">
        <form method="dialog">
            <button aria-label="Tutup"><i class="x"></i></button>
        </form>
        <h2>SMAN 1 Sungai Tabuk</h2>
        <p>Kabupaten Banjar, Kalimantan Selatan</p>
        <img src="{{ asset('assets/gedung.webp') }}" alt="Gedung SMAN 1 Sungai Tabuk">
        <p>NPSN: 30300242 · Akreditasi: A</p>
    </dialog>

    <dialog id="help" aria-label="Bantuan">
        <form method="dialog">
            <button aria-label="Tutup"><i class="x"></i></button>
        </form>
        <h2>Bantuan</h2>
        <p><strong>Orang tua</strong><br>Masukkan nama lengkap siswa dan PIN enam digit dari operator untuk melihat riwayat kehadiran.</p>
        <p><strong>Siswa</strong><br>Masuk dengan NIS dan kata sandi dari operator untuk membuka kartu QR.</p>
        <p><strong>Operator</strong><br>Buka Scanner dan pilih mode sebelum memindai kartu. Untuk izin keluar, isi alasan terlebih dahulu.</p>
    </dialog>

    @stack('scripts')
</body>
</html>