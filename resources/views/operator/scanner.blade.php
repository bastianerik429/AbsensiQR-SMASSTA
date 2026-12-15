<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Scanner gerbang · Gerbang Siswa SMAN 1 Sungai Tabuk</title>

    <link rel="stylesheet"
          href="{{ asset('css/scanner.css') }}">
    <style>
        @media (min-width: 900px) {
            main {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
                align-items: start;
            }

            main > .banner,
            main > .stats {
                grid-column: 1 / -1;
                margin: 0;
            }

            .scanner-grid {
                display: contents;
            }

            .mode-panel,
            .permit-panel,
            .scanner-grid > .panel:first-child {
                grid-column: 1;
                margin: 0;
            }

            .mode-options {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .scanner-grid > .panel:last-child {
                grid-column: 2;
                grid-row: 3 / span 2;
                margin: 0;
            }
        }
    </style>
</head>

<body>

<header>

    <div>
        <h2>GerbangSiswa</h2>
        <small>SMA Negeri 1 Sungai Tabuk</small>
    </div>

    <a href="{{ route('operator.dashboard') }}"
       class="back">
        ← Kembali ke Dashboard
    </a>

</header>

<main>

    <!-- Banner scanner -->

    <section class="banner">

        <small>GERBANG SEKOLAH</small>

        <h1>Scanner kehadiran</h1>

        <p>
            Batas masuk {{ $settings->arrival }} WITA · Durasi izin {{ $settings->minutes }} menit.
        </p>

    </section>

    <!-- Informasi pengaturan sekolah -->

    <div class="stats">

        <div class="card">
            <span>Batas Masuk</span>

            <h2>
                {{ $settings->arrival }} WITA
            </h2>
        </div>

        <div class="card">
            <span>Durasi Izin</span>

            <h2>
                {{ $settings->minutes }} Menit
            </h2>
        </div>

        <div class="card">
            <span>Waktu Sekarang</span>

            <h2 id="clock">00:00:00</h2>
        </div>

    </div>

    <!-- Pilihan Mode gerbang -->

<section class="panel mode-panel">

    <h2>Mode gerbang</h2>

    <p>
        Pilih jenis absensi sebelum melakukan pemindaian.
    </p>

    <div class="mode-options">

        <label class="mode-option">

            <input type="radio"
                   name="direction"
                   value="Masuk"
                   checked>

            ↳ Masuk

        </label>

        <label class="mode-option">

            <input type="radio"
                   name="direction"
                   value="Keluar">

            Pulang (Keluar)

        </label>

        <label class="mode-option">

            <input type="radio"
                   name="direction"
                   value="Izin keluar">

            Izin Keluar

        </label>

        <label class="mode-option">

            <input type="radio"
                   name="direction"
                   value="Kembali ke sekolah">

            Kembali ke Sekolah

        </label>

    </div>

</section>

<!-- Form alasan izin -->

<section class="panel permit-panel"
         id="permitFields"
         hidden>

    <h2>Alasan Izin Keluar</h2>

    <p>
        Masukkan keperluan siswa sebelum memindai QR Code.
    </p>

    <label for="reason">
        Alasan izin
    </label>

    <textarea id="reason"
              rows="4"
              maxlength="250"
              placeholder="Contoh: Mengambil buku yang tertinggal di rumah"></textarea>

    <small>
        Durasi maksimal izin {{ $settings->minutes }} menit.
    </small>

</section>

<div class="scanner-grid">

        <!-- Scanner kamera -->

        <section class="panel">

            <h2>Pemindaian Kamera</h2>

            <p>
                Arahkan QR Code siswa ke kamera.
            </p>

            <div class="camera-box">

                <video id="video"
                       autoplay
                       muted
                       playsinline
                       hidden>
                </video>

                <div id="cameraPlaceholder">
                    Kamera belum diaktifkan
                </div>

            </div>

            <div class="buttons">

                <button id="startCamera"
                        class="btn-green">
                    Aktifkan webcam
                </button>

                <button id="stopCamera"
                        class="btn-red"
                        disabled>
                    Matikan Kamera
                </button>

            </div>

        </section>

        <!-- Scan dari gambar -->

        <section class="panel">

            <h2>Scan dari gambar</h2>

            <p>
                Pilih PNG kartu siswa untuk mencatat pemindaian tanpa kamera.
            </p>

            <div class="upload-box">

                <label for="qrFile">
                    Pilih Gambar QR Code
                </label>

                <input type="file"
                       id="qrFile"
                       accept="image/png,image/jpeg">

                <small>
                    Format PNG atau JPG
                </small>

            </div>

            <!-- Status pembacaan -->

            <div id="status"
                 class="status"
                 role="status">

                Scanner siap digunakan.

            </div>

            <!-- Hasil pemindaian -->

            <div id="result"
                 class="result"
                 hidden>

                <h3>Identitas Siswa</h3>

                <div class="identity">
                    <span>Nama</span>
                    <strong id="studentName"></strong>
                </div>

                <div class="identity">
                    <span>NIS</span>
                    <strong id="studentNis"></strong>
                </div>

                <div class="identity">
                    <span>Kelas</span>
                    <strong id="studentClass"></strong>
                </div>

                <div class="identity">
                    <span>Waktu Scan</span>
                    <strong id="scanTime"></strong>
                </div>
                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity" id="reasonRow" hidden>
                    <span>Alasan Izin</span>
                    <strong id="permitReason"></strong>
                </div>

                <div class="identity" id="deadlineRow" hidden>
                    <span>Batas Kembali</span>
                    <strong id="permitDeadline"></strong>
                </div>

            </div>

        </section>

    </div>

</main>

<canvas id="canvas" hidden></canvas>

<script src="{{ asset('assets/jsQR.js') }}"></script>

<script src="{{ asset('assets/scanner.js') }}"></script>

</body>
</html>