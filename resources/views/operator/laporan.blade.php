<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laporan Absensi - GerbangSiswa</title>

    <link rel="stylesheet"
          href="{{ asset('css/operator.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/laporan.css') }}">

</head>

<body>

<header>

    <div class="brand">

        <h2>GerbangSiswa</h2>

        <small>SMA Negeri 1 Sungai Tabuk</small>

    </div>

    <div class="profile">

        <span>{{ auth()->user()->name }}</span>

        <form action="{{ route('logout') }}"
              method="POST">

            @csrf

            <button type="submit" class="logout">
                Keluar
            </button>

        </form>

    </div>

</header>

<main class="report-container">

    <!-- Navigasi -->

    <a href="{{ route('operator.dashboard') }}"
       class="back-dashboard">

        ← Kembali ke Dashboard

    </a>

    <!-- Banner laporan -->

    <section class="banner">

        <small>RUANG OPERATOR</small>

        <h1>Laporan Absensi Siswa</h1>

        <p>
            Rekap kehadiran dan kedisiplinan siswa.
        </p>

        <p>
            {{ \Carbon\Carbon::parse($tanggal)
                ->locale('id')
                ->translatedFormat('l, d F Y') }}
        </p>

    </section>

    <!-- Statistik laporan -->

    <section class="report-stats">

        <div class="report-card">

            <p>Total Siswa</p>

            <h2>{{ $totalSiswa }}</h2>

            <small>Siswa terdaftar</small>

        </div>

        <div class="report-card green">

            <p>Hadir</p>

            <h2>{{ $totalHadir }}</h2>

            <small>Sudah melakukan absensi</small>

        </div>

        <div class="report-card orange">

            <p>Terlambat</p>

            <h2>{{ $totalTerlambat }}</h2>

            <small>Melewati jam masuk</small>

        </div>

        <div class="report-card red">

            <p>Belum Masuk</p>

            <h2>{{ $belumMasuk }}</h2>

            <small>Belum melakukan absensi</small>

        </div>

        <div class="report-card blue">

            <p>Izin Keluar</p>

            <h2>{{ $totalIzin }}</h2>

            <small>Total kejadian izin</small>

        </div>

    </section>

    <!-- Filter laporan -->

    <!-- Tabel laporan -->

    <section class="content">

        <h2>Rekap Kehadiran Siswa</h2>

        <p class="description">
            Informasi kehadiran seluruh siswa.
            Waktu ditampilkan dalam WITA.
        </p>

        <div class="table-container">

            <table class="report-table">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Status Masuk</th>
                        <th>Terlambat</th>
                        <th>Izin</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($laporan as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->username }}</td>

                            <td>{{ $item->name }}</td>

                            <td>{{ $item->class_name }}</td>

                            <td>

                                {{ $item->jam_masuk
                                    ? \Carbon\Carbon::parse(
                                        $item->jam_masuk
                                      )->format('H:i:s')
                                    : '—' }}

                            </td>

                            <td>

                                {{ $item->jam_pulang
                                    ? \Carbon\Carbon::parse(
                                        $item->jam_pulang
                                      )->format('H:i:s')
                                    : '—' }}

                            </td>

                            <td>

                                <span class="report-badge {{ $item->warna }}">

                                    {{ $item->status }}

                                </span>

                            </td>

                            <td>

                                @if ($item->terlambat !== null)

                                    {{ $item->terlambat }} menit

                                @else

                                    —

                                @endif

                            </td>

                            <td>

                                {{ $item->jumlah_izin }} kali

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9" class="empty">

                                Data laporan tidak tersedia.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="report-footer">

            {{ $laporan->count() }} siswa ditampilkan

        </div>

    </section>

</main>

</body>

</html>