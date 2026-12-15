<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Operator - GerbangSiswa</title>

    <link rel="stylesheet"
          href="{{ asset('css/operator.css') }}">
    <link rel="stylesheet"
          href="{{ asset('css/navigasi.css') }}">

</head>

<body>

<header>

    <div class="brand">
        <h2>GerbangSiswa</h2>
        <small>SMA Negeri 1 Sungai Tabuk</small>
    </div>

    <div class="profile">

        <span>{{ auth()->user()->name }}</span>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="logout" type="submit">
                Keluar
            </button>

        </form>

    </div>

</header>

<main>

    <section class="banner">

        <small>RUANG OPERATOR</small>

        <h1>Aktivitas gerbang</h1>

        <p>
            Selamat datang, {{ auth()->user()->name }}.
        </p>

        <p>
            {{ now('Asia/Makassar')->locale('id')
                ->translatedFormat('l, d F Y') }}
        </p>

    </section>

    <!-- Statistik -->

    <div class="stats">

        <div class="card">

            <p>Total Siswa</p>

            <h2>{{ $totalSiswa }}</h2>

            <small>Siswa terdaftar</small>

        </div>

        <div class="card">

            <p>Total Kelas</p>

            <h2>{{ $totalKelas }}</h2>

            <small>Kelas terdaftar</small>

        </div>

        <div class="card">

            <p>Token QR</p>

            <h2>{{ $totalQR }}</h2>

            <small>Siswa dengan token QR</small>

        </div>

    </div>

    <!-- Integrasi sistem absensi Alwi -->

@php
    $statsAbsensi = \App\Discipline::todayStats();
    $aktivitas = \App\Discipline::recentActivities();
@endphp

<section class="content attendance-section">

    <div class="attendance-header">

        <div>

            <h2>Absensi Hari Ini</h2>

            <p class="description">
                Pantau kehadiran dan perizinan siswa.
            </p>

        </div>

        <a href="{{ route('operator.scanner') }}"
           class="btn-scanner">

            Buka scanner gerbang ↗

        </a>

    </div>

    <div class="attendance-grid">

        <div class="attendance-card green">

            <p>Tepat Waktu</p>

            <h2>
                {{ $statsAbsensi['tepat_waktu'] }}
            </h2>

            <small>Siswa</small>

        </div>

        <div class="attendance-card orange">

            <p>Terlambat</p>

            <h2>
                {{ $statsAbsensi['terlambat'] }}
            </h2>

            <small>Siswa</small>

        </div>

        <div class="attendance-card blue">

            <p>Sedang Izin</p>

            <h2>
                {{ $statsAbsensi['sedang_izin'] }}
            </h2>

            <small>Siswa</small>

        </div>

        <div class="attendance-card red">

            <p>Lewat Batas Izin</p>

            <h2>
                {{ $statsAbsensi['lewat_batas'] }}
            </h2>

            <small>Siswa</small>

        </div>

        <div class="attendance-card gray">

            <p>Belum Masuk</p>

            <h2>
                {{ $statsAbsensi['belum_masuk'] }}
            </h2>

            <small>Siswa</small>

        </div>

    </div>

</section>

<!-- Riwayat aktivitas absensi -->

<section class="content activity-section">

    <h2>Aktivitas Terbaru</h2>

    <p class="description">
        Sepuluh aktivitas terakhir siswa hari ini.
    </p>

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Aktivitas</th>
                    <th>Waktu</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($aktivitas as $activity)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $activity->username }}</td>

                        <td>{{ $activity->name }}</td>

                        <td>{{ $activity->class_name }}</td>

                        <td>
                            <span class="activity-badge">
                                {{ $activity->activity }}
                            </span>
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $activity->recorded_at
                            )->format('H:i:s') }} WITA
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="empty">
                            Belum ada aktivitas absensi hari ini.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

<!-- Navigasi laporan absensi -->

    <section class="operator-report-nav">

        <div>

            <h2>Laporan Absensi</h2>

            <p>
                Lihat rekap kehadiran, keterlambatan,
                perizinan siswa dan download laporan Excel.
            </p>

        </div>

        <a href="{{ route('operator.laporan') }}"
           class="btn-open-report">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="19"
                 height="19"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>

                <polyline points="14 2 14 8 20 8"/>

                <line x1="8" y1="13" x2="16" y2="13"/>

                <line x1="8" y1="17" x2="16" y2="17"/>

            </svg>

            Laporan disiplin &amp; ekspor Excel →

        </a>

    </section>

    <!-- Form tambah siswa -->
<section class="content tambah-siswa">

    <h2>Tambah Siswa</h2>

    <p class="description">
        Daftarkan akun siswa baru untuk menggunakan sistem absensi.
    </p>

    @if (session('success'))
        <div class="alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('operator.siswa.store') }}"
          method="POST">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label for="name">Nama Siswa</label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       maxlength="80"
                       required>

                @error('name')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="nis">NIS</label>

                <input type="text"
                       id="nis"
                       name="nis"
                       value="{{ old('nis') }}"
                       placeholder="Contoh 26004"
                       inputmode="numeric"
                       maxlength="30"
                       required>

                @error('nis')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="class_name">Kelas</label>

                <input type="text"
                       id="class_name"
                       name="class_name"
                       value="{{ old('class_name') }}"
                       placeholder="Contoh X-A"
                       maxlength="30"
                       required>

                @error('class_name')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Minimal 8 karakter"
                       autocomplete="new-password"
                       minlength="8"
                       maxlength="64"
                       required>

                @error('password')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-simpan">
                + Simpan Siswa
            </button>

            <button type="reset" class="btn btn-batal">
                Reset Form
            </button>

        </div>

    </form>

</section>

<!-- Daftar siswa -->

    <section class="content">

        <h2>Daftar Siswa</h2>

        <p class="description">
            Cari siswa berdasarkan nama, NIS atau kelas.
        </p>

        @if ($errors->hasAny(['search', 'kelas']))

            <p role="alert">
                {{ $errors->first() }}
            </p>

        @endif

        <!-- Pencarian dan filter -->

        <form action="{{ route('operator.dashboard') }}"
              method="GET"
              class="filter">

            <input
                type="search"
                name="search"
                placeholder="Cari nama atau NIS..."
                aria-label="Cari nama atau NIS"
                value="{{ request('search') }}"
            >

            <select name="kelas" aria-label="Filter kelas">

                <option value="">Semua Kelas</option>

                @foreach ($kelas as $item)

                    <option
                        value="{{ $item }}"
                        @selected(request('kelas') == $item)>

                        {{ $item }}

                    </option>

                @endforeach

            </select>

            <button type="submit" class="btn">
                Cari
            </button>

            <a href="{{ route('operator.dashboard') }}"
               class="reset">
                Reset
            </a>

        </form>

        <div id="pilih-kelas" style="display: flex; flex-wrap: wrap; gap: 8px; margin: 16px 0;">
    @foreach ($kelas as $namaKelas)
        <a href="{{ request()->fullUrlWithQuery(['kelas' => $namaKelas, 'page' => 1]) }}#pilih-kelas"
           class="{{ request('kelas') == $namaKelas ? 'btn' : 'reset' }}">
            {{ $namaKelas }}
        </a>
    @endforeach
</div>

@if (request()->filled('kelas') || request()->filled('search'))
    <!-- Tabel siswa -->

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status QR</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @php
    $siswaHalaman = $siswa->getCollection()
        ->sortBy('class_name', SORT_NATURAL)
        ->values();
@endphp

@forelse ($siswaHalaman as $item)
    @if ($loop->first || $siswaHalaman[$loop->index - 1]->class_name !== $item->class_name)
        <tr>
            <th colspan="6" style="background: #e8f3ec; color: #14532d; text-align: left; padding: 12px;">
                Kelas {{ $item->class_name ?: 'Belum ditentukan' }}
            </th>
        </tr>
    @endif

                        <tr>

                            <td>
                                {{ $siswa->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $item->username }}</td>

                            <td>{{ $item->name }}</td>

                            <td>{{ $item->class_name }}</td>

                            <td>

                                @if ($item->qr_token)

                                    <span class="active">
                                        Tersedia
                                    </span>

                                @else

                                    <span class="inactive">
                                        Belum tersedia
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if ($item->qr_token)

                                    <a href="{{ route('operator.siswa.kartu', $item->id) }}"
                                       class="btn-qr">
                                        Lihat QR &amp; PIN
                                    </a>

                                @else

                                    <span class="qr-disabled">
                                        Tidak tersedia
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Data siswa tidak ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">

            <p>{{ $siswa->total() }} siswa ditemukan</p>

            <div>

                @if ($siswa->previousPageUrl())

                    <a href="{{ $siswa->previousPageUrl() }}">
                        Sebelumnya
                    </a>

                @endif

                @if ($siswa->nextPageUrl())

                    <a href="{{ $siswa->nextPageUrl() }}">
                        Selanjutnya
                    </a>

                @endif

            </div>

        </div>

        @else
        <p>Pilih kelas atau cari nama/NIS untuk melihat siswa.</p>
    @endif
</section>

</main>

</body>
</html>