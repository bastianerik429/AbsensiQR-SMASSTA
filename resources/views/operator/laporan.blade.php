@extends('layout')

@section('title', 'Laporan disiplin')

@push('styles')
<style>
    @import url("{{ asset('css/operator.css') }}") layer(operator);
    @import url("{{ asset('css/laporan.css') }}") layer(laporan);

    .page > main {
        box-sizing: border-box;
        width: 100%;
        max-width: none;
        min-width: 0;
    }

    .report-page {
        display: grid;
        gap: 20px;
        min-width: 0;
    }

    .report-page > section {
        min-width: 0;
        margin: 0;
    }

    .report-page .hero .btn-export-excel {
        display: inline-flex;
        align-items: center;
        margin-bottom: 12px;
        padding: 9px 15px;
        border-radius: 8px;
        background: #ead58f;
        color: #103d28;
        font-weight: 700;
        text-decoration: none;
    }

    .report-page .table-container {
        max-width: 100%;
        overflow-x: auto;
    }
    .report-page .report-heading a.btn-export-excel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #166534;
        color: #fff;
    }

    .report-page .report-heading a.btn-export-excel svg {
        stroke: currentColor;
    }
</style>
@endpush

@section('body')
<div class="report-page">
<!-- Banner laporan -->

    <section class="hero">

        <div class="over">RUANG OPERATOR</div>

        <h1>Laporan kedisiplinan</h1>

        <a class="btn-export-excel"
           href="{{ route('operator.laporan', [
               'tanggal' => $tanggal,
               'kelas' => $kelas,
               'export' => 'excel'
           ]) }}">
            Unduh Excel
        </a>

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

    <section class="content report-filter-section">

        <h2>Filter Laporan</h2>

        <p class="description">
            Pilih tanggal dan kelas untuk melihat
            rekap kehadiran siswa.
        </p>

        @if ($errors->any())

            <div class="report-alert" role="alert">

                {{ $errors->first() }}

            </div>

        @endif

        <form action="{{ route('operator.laporan') }}"
              method="GET"
              class="report-filter">

            <!-- Filter tanggal -->

            <div class="report-field">

                <label for="tanggal">
                    Tanggal Absensi
                </label>

                <input type="date"
                       id="tanggal"
                       name="tanggal"
                       value="{{ $tanggal }}"
                       max="{{ now('Asia/Makassar')->toDateString() }}"
                       required>

            </div>

            <!-- Filter kelas -->

            <div class="report-field">

                <label for="kelas">
                    Kelas
                </label>

                <select id="kelas" name="kelas">

                    <option value="">
                        Semua Kelas
                    </option>

                    @foreach ($daftarKelas as $itemKelas)

                        <option
                            value="{{ $itemKelas }}"
                            @selected($kelas === $itemKelas)>

                            {{ $itemKelas }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Tombol filter -->

            <div class="report-actions">

                <button type="submit"
                        class="btn-filter-report">

                    Terapkan Filter

                </button>

                <a href="{{ route('operator.laporan') }}"
                   class="btn-reset-report">

                    Reset

                </a>

            </div>

        </form>

        <!-- Informasi filter aktif -->

        <div class="active-filter">

            <span>

                Tanggal:

                <strong>
                    {{ \Carbon\Carbon::parse($tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y') }}
                </strong>

            </span>

            <span>

                Kelas:

                <strong>
                    {{ $kelas ?? 'Semua Kelas' }}
                </strong>

            </span>

        </div>

    </section>

    <!-- Tabel laporan -->

    <section class="content">

        <div class="report-heading">

            <h2>Rekap Kehadiran Siswa</h2>

            <a href="{{ route('operator.laporan', [
                    'tanggal' => $tanggal,
                    'kelas' => $kelas,
                    'export' => 'excel'
                ]) }}"
               class="btn-export-excel">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M12 3v12"></path>
                    <path d="M7 10l5 5 5-5"></path>
                    <path d="M5 17v3h14v-3"></path>

                </svg>

                Download Excel

            </a>

        </div>

        <p class="description">
            Informasi kehadiran siswa sesuai tanggal dan kelas yang dipilih.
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
</div>
@endsection
