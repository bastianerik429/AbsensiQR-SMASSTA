<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Monitoring Orang Tua - GerbangSiswa</title>

    <link rel="stylesheet"
          href="{{ asset('css/monitoring.css') }}">

</head>

<body>

<main class="container" style="width: 100%; max-width: 1100px; margin: 24px auto;">

    <!-- Header -->

    <header class="header">

        <img class="logo"
     src="{{ asset('assets/logo.webp') }}"
     alt="Logo SMAN 1 Sungai Tabuk"
     width="58" height="58"
     style="object-fit: contain; border-radius: 50%;">

        <div>

            <h1>GerbangSiswa</h1>

            <p>SMA Negeri 1 Sungai Tabuk</p>

        </div>

    </header>

    <section aria-labelledby="judul-pantauan"
         style="display: flex; flex-wrap: wrap; align-items: center; gap: 24px; padding: clamp(20px, 4vw, 34px); margin-bottom: 24px; border-radius: 16px; background: linear-gradient(105deg, #103b29, #256e42); color: white;">

    <div style="flex: 1 1 260px;">
        <span style="color: #ead58f;">PORTAL KELUARGA</span>
        <h2 id="judul-pantauan" style="margin: 12px 0; color: white; line-height: 1.1;">
            Pantau kehadiran<br>anak di sekolah.
        </h2>
        <p style="margin: 0; color: #f1f6f0;">
            Lihat kapan anak masuk dan keluar melalui catatan pemindaian di gerbang sekolah.
        </p>
    </div>

    <figure style="flex: 1 1 240px; min-width: 0; margin: 0;">
        <img src="{{ asset('assets/sekolah.webp') }}"
             alt="Papan nama dan taman SMAN 1 Sungai Tabuk"
             style="display: block; width: 100%; aspect-ratio: 1.76; object-fit: cover; border-radius: 14px;">
        <figcaption style="margin-top: 6px; color: white;">
            SMAN 1 Sungai Tabuk • Kalimantan Selatan
        </figcaption>
    </figure>
</section>

    <section class="content">

        <p class="label-section">
            RUANG ORANG TUA
        </p>

        <h2>Cek kehadiran anak</h2>

        <p class="description">
            Pantau kehadiran, waktu masuk, waktu pulang
            dan perizinan anak Anda dengan mudah.
        </p>

        <!-- Pesan kesalahan -->

        @isset($error)

            <div class="alert-error" role="alert">

                {{ $error }}

            </div>

        @endisset

        @if (!isset($siswa))

            <!-- Formulir identitas keluarga -->

            <form action="{{ route('monitoring.verify') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label for="nama">
                        Nama Lengkap Siswa
                    </label>

                    <input type="text"
                           id="nama"
                           name="nama"
                           placeholder="Masukkan nama lengkap siswa"
                           maxlength="80"
                           required>

                </div>

                <div class="form-group">

                    <label for="pin">
                        PIN Keluarga
                    </label>

                    <input type="password"
                           id="pin"
                           name="pin"
                           placeholder="Masukkan 6 digit PIN"
                           inputmode="numeric"
                           pattern="[0-9]{6}"
                           minlength="6"
                           maxlength="6"
                           autocomplete="off"
                           required>

                </div>

                <button type="submit"
                        class="btn-primary">

                    Pantau Kehadiran

                </button>

            </form>

            <!-- Informasi keluarga -->

            <div class="info-box">

                <strong>Informasi PIN Keluarga</strong>

                <p>
                    Gunakan PIN enam digit yang diberikan
                    oleh operator sekolah. Jika lupa PIN,
                    silakan hubungi pihak sekolah.
                </p>

            </div>

        @else

            <!-- Verifikasi berhasil -->

            <div class="alert-success" role="status">

                ✓ Verifikasi Berhasil

            </div>

            <!-- Identitas siswa -->

            <section class="student-result">

                <h3>Identitas Siswa</h3>

                <div class="identity">

                    <span>Nama Siswa</span>

                    <strong>
                        {{ $siswa['nama'] }}
                    </strong>

                </div>

                <div class="identity">

                    <span>Kelas</span>

                    <strong>
                        {{ $siswa['kelas'] }}
                    </strong>

                </div>

            </section>

            <!-- Informasi kehadiran siswa -->

            @isset($monitoring)

                <section class="attendance-card">

                    <h3>Kehadiran Hari Ini</h3>

                    <p class="attendance-date">
                        {{ $monitoring['tanggal'] }}
                    </p>

                    <div class="attendance-status
                                {{ $monitoring['warna'] }}">

                        {{ $monitoring['status'] }}

                    </div>

                    <div class="time-grid">

                        <div class="time-card">

                            <span>Jam Masuk</span>

                            <strong>
                                {{ $monitoring['masuk'] }}
                            </strong>

                        </div>

                        <div class="time-card">

                            <span>Jam Pulang</span>

                            <strong>
                                {{ $monitoring['pulang'] }}
                            </strong>

                        </div>

                    </div>

                    <div class="identity">

                        <span>Kedisiplinan</span>

                        <strong>
                            {{ $monitoring['kedisiplinan'] }}
                        </strong>

                    </div>

                    <div class="identity">

                        <span>Keterlambatan</span>

                        <strong>

                            @if ($monitoring['terlambat'] !== null)

                                {{ $monitoring['terlambat'] }} menit

                            @else

                                —

                            @endif

                        </strong>

                    </div>

                </section>

                <!-- Informasi perizinan siswa -->

                <section class="permit-card">

                    <h3>Informasi Perizinan</h3>

                    <div class="identity">

                        <span>Status Izin</span>

                        <strong>
                            {{ $monitoring['status_izin'] }}
                        </strong>

                    </div>

                    @if ($monitoring['jam_izin'])

                        <div class="identity">

                            <span>Waktu Keluar</span>

                            <strong>
                                {{ $monitoring['jam_izin'] }}
                            </strong>

                        </div>

                    @endif

                    @if ($monitoring['alasan_izin'])

                        <div class="permit-reason">

                            <strong>Alasan Izin</strong>

                            <p>
                                {{ $monitoring['alasan_izin'] }}
                            </p>

                        </div>

                    @endif

                    @if ($monitoring['batas_kembali'])

                        <div class="identity">

                            <span>Batas Kembali</span>

                            <strong>
                                {{ $monitoring['batas_kembali'] }}
                            </strong>

                        </div>

                    @endif

                    @if ($monitoring['jam_kembali'])

                        <div class="identity">

                            <span>Terakhir Kembali</span>

                            <strong>
                                {{ $monitoring['jam_kembali'] }}
                            </strong>

                        </div>

                        <div class="identity">

                            <span>Status Kembali</span>

                            <strong>
                                {{ $monitoring['status_kembali'] }}
                            </strong>

                        </div>

                    @endif

                </section>

            @endisset

            <!-- riwayat aktivitas siswa -->

            @isset($riwayat)

                <section class="history-card">

                    <h3>riwayat aktivitas</h3>

                    <p class="history-description">
                        aktivitas siswa selama 7 hari terakhir.
                    </p>

                    <div class="history-list">

                        @forelse ($riwayat as $item)

                            <article class="history-item">

                                <div class="history-info">

                                    <span class="history-badge
                                        {{ $item['warna'] }}">

                                        {{ $item['aktivitas'] }}

                                    </span>

                                    <p class="history-date">

                                        {{ $item['tanggal'] }}

                                    </p>

                                    @if ($item['alasan'])

                                        <p class="history-reason">

                                            alasan:
                                            {{ $item['alasan'] }}

                                        </p>

                                    @endif

                                </div>

                                <div class="history-time">

                                    <strong>

                                        {{ $item['jam'] }}

                                    </strong>

                                    <small>wita</small>

                                </div>

                            </article>

                        @empty

                            <div class="history-empty">

                                belum ada riwayat aktivitas
                                dalam 7 hari terakhir.

                            </div>

                        @endforelse

                    </div>

                    <div class="history-total">

                        {{ $riwayat->count() }} aktivitas tercatat

                    </div>

                </section>

            @endisset

            <a href="{{ route('monitoring.index') }}"
               class="btn-primary">

                ← Kembali ke Monitoring

            </a>

        @endif

        <!-- Navigasi login -->

        <div class="login-link">

            <a href="{{ route('login') }}">

                Login Operator dan Siswa →

            </a>

        </div>

    </section>

    <!-- Footer -->

    <footer class="footer">

        © {{ now()->year }} GerbangSiswa · SMASSTA

    </footer>

</main>

</body>
</html>