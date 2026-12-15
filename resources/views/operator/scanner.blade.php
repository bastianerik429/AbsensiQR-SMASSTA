@extends('layout')

@section('title', 'Scanner gerbang')

@push('styles')
<style>
    .page > main {
        box-sizing: border-box;
        width: 100%;
        max-width: none;
        min-width: 0;
    }

    .scanner-page {
        display: grid;
        gap: 20px;
        width: 100%;
        min-width: 0;
    }

    .scanner-page .hero,
    .scanner-page section {
        margin: 0;
        min-width: 0;
    }

    .scanner-page .hero {
        background: linear-gradient(105deg, #103b29, #256e42);
        color: white;
    }

    .scanner-page .hero h1,
    .scanner-page .hero p {
        color: white;
    }

    .scanner-page .hero .over {
        color: #ead58f;
    }

    .scanner-page .hero p {
        margin-bottom: 0;
    }

    .scanner-page [hidden] {
        display: none !important;
    }

    .scanner-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .scanner-stat {
        padding: 16px 20px;
        background: white;
        border: 1px solid #d9dfd5;
        border-radius: 12px;
    }

    .scanner-stat span,
    .scanner-stat strong {
        display: block;
    }

    .scanner-stat span {
        margin-bottom: 4px;
        color: #526154;
        font-size: 14px;
    }

    .scanner-stat strong {
        color: #103d28;
        font-size: 21px;
    }

    .scanner-columns {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
    }

    .scanner-column {
        display: grid;
        gap: 16px;
        min-width: 0;
    }

    .scanner-page .mode-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .scanner-page .mode-option {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        padding: 12px;
        border: 1px solid #cbd8ce;
        border-radius: 9px;
        background: #f6f9f6;
        cursor: pointer;
    }

    .scanner-page .mode-option:has(input:checked) {
        border-color: #237447;
        background: #e1f5e5;
        color: #103d28;
    }

    .scanner-page .mode-option input {
        width: auto;
        margin: 0;
        accent-color: #195e46;
    }

    .scanner-page .permit-panel {
        border-left: 4px solid #c68520;
    }

    .scanner-page textarea {
        box-sizing: border-box;
        width: 100%;
        margin: 5px 0 8px;
        padding: 10px 12px;
        resize: vertical;
        border: 1px solid #b9c7bc;
        border-radius: 8px;
        font: inherit;
    }

    .scanner-page .camera-box {
        display: grid;
        place-items: center;
        position: relative;
        overflow: hidden;
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #152c23;
        border-radius: 12px;
        color: white;
        text-align: center;
    }

    .scanner-page .camera-box video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .scanner-page #cameraPlaceholder {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 12px;
    }

    .scanner-page .buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .scanner-page .btn-red {
        background: #a52b2b;
    }

    .scanner-page button:disabled {
        opacity: 0.45;
        cursor: default;
    }

    .scanner-page .upload-box {
        display: grid;
        gap: 8px;
        padding: 18px;
        border: 1px dashed #85ac92;
        border-radius: 10px;
        background: #eff7f0;
    }

    .scanner-page .upload-box label {
        margin: 0;
    }

    .scanner-page .upload-box input {
        box-sizing: border-box;
        max-width: 100%;
        margin: 0;
    }

    .scanner-page .status {
        margin-top: 14px;
        padding: 12px;
        border-radius: 8px;
        background: #edf3ed;
    }

    .scanner-page .result {
        margin-top: 12px;
        padding: 16px;
        border: 1px solid #bdd9c5;
        border-radius: 10px;
        background: #f2faf4;
    }

    .scanner-page .result h3 {
        margin: 0 0 8px;
        color: #103d28;
    }

    .scanner-detail {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 7px 0;
        border-bottom: 1px solid #dce8df;
    }

    .scanner-detail strong {
        text-align: right;
        overflow-wrap: anywhere;
    }

    @media (max-width: 900px) {
        .scanner-columns {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .scanner-stats {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .scanner-stat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
        }

        .scanner-stat span {
            margin: 0;
        }

        .scanner-page .mode-options {
            grid-template-columns: 1fr;
        }
    }
    /* Batas masuk dan durasi izin sudah ditampilkan pada banner. */
    .scanner-page .scanner-stats {
        display: none;
    }

    /* Tampilkan pratinjau hanya saat video kamera aktif. */
    .scanner-page .camera-box:has(video[hidden]) {
        display: none;
    }

    .scanner-page .camera-box:has(video:not([hidden])) {
        aspect-ratio: auto;
        background: #152c23;
    }

    .scanner-page .camera-box video:not([hidden]) {
        display: block;
        width: 100%;
        height: auto;
        max-height: 360px;
        object-fit: contain;
    }
    .scanner-columns > .scanner-column:first-child {
        gap: 16px;
        padding: 24px;
        background: white;
        border: 1px solid #d9dfd5;
        border-radius: 14px;
        box-shadow: 0 4px 10px #1b311720;
    }

    .scanner-columns > .scanner-column:first-child > section {
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }
</style>
@endpush

@section('body')
<div class="scanner-page">

    <div class="hero">
        <div class="over">GERBANG SEKOLAH</div>
        <h1>Scanner kehadiran</h1>
        <p>
            Batas masuk {{ $settings->arrival }} WITA
            · Durasi izin {{ $settings->minutes }} menit.
        </p>
    </div>

    <div class="scanner-stats">
        <div class="scanner-stat">
            <span>Batas masuk</span>
            <strong>{{ $settings->arrival }} WITA</strong>
        </div>

        <div class="scanner-stat">
            <span>Durasi izin</span>
            <strong>{{ $settings->minutes }} menit</strong>
        </div>

        <div class="scanner-stat">
            <span>Waktu sekarang</span>
            <strong id="clock">00:00:00</strong>
        </div>
    </div>

    <div class="scanner-columns">

        <div class="scanner-column">
            <section class="panel mode-panel">
                <h2>Mode gerbang</h2>
                <p>Pilih jenis absensi sebelum memindai kartu siswa.</p>

                <div class="mode-options" role="group" aria-label="Mode gerbang">
                    <label class="mode-option">
                        <input type="radio" name="direction" value="Masuk" checked>
                        ↳ Masuk
                    </label>

                    <label class="mode-option">
                        <input type="radio" name="direction" value="Keluar">
                        Pulang (Keluar)
                    </label>

                    <label class="mode-option">
                        <input type="radio" name="direction" value="Izin keluar">
                        Izin keluar
                    </label>

                    <label class="mode-option">
                        <input type="radio" name="direction" value="Kembali ke sekolah">
                        Kembali ke sekolah
                    </label>
                </div>
            </section>

            <section class="panel permit-panel" id="permitFields" hidden>
                <h2>Alasan izin keluar</h2>
                <p>Masukkan keperluan siswa sebelum memindai kartu.</p>

                <label for="reason">Alasan izin</label>
                <textarea id="reason"
                          rows="4"
                          maxlength="250"
                          placeholder="Contoh: Mengambil buku yang tertinggal di rumah"></textarea>

                <small>Durasi maksimal izin {{ $settings->minutes }} menit.</small>
            </section>

            <section class="panel">
                <h2>Pemindaian kamera</h2>
                <p>Arahkan QR Code siswa ke kamera.</p>

                <div class="camera-box">
                    <video id="video" autoplay muted playsinline hidden></video>
                    <div id="cameraPlaceholder">Kamera belum diaktifkan</div>
                </div>

                <div class="buttons">
                    <button type="button" id="startCamera" class="btn-green">
                        Aktifkan webcam
                    </button>

                    <button type="button" id="stopCamera" class="btn-red" disabled>
                        Matikan kamera
                    </button>
                </div>
            </section>
        </div>

        <div class="scanner-column">
            <section class="panel">
                <h2>Scan dari gambar</h2>
                <p>Pilih gambar kartu siswa untuk mencatat pemindaian tanpa kamera.</p>

                <div class="upload-box">
                    <label for="qrFile">Pilih gambar QR Code</label>
                    <input type="file" id="qrFile" accept="image/png,image/jpeg">
                    <small>Format PNG atau JPG</small>
                </div>

                <div id="status" class="status" role="status">
                    Scanner siap digunakan.
                </div>

                <div id="result" class="result" hidden>
                    <h3>Identitas siswa</h3>

                    <div class="scanner-detail">
                        <span>Nama</span>
                        <strong id="studentName"></strong>
                    </div>

                    <div class="scanner-detail">
                        <span>NIS</span>
                        <strong id="studentNis"></strong>
                    </div>

                    <div class="scanner-detail">
                        <span>Kelas</span>
                        <strong id="studentClass"></strong>
                    </div>

                    <div class="scanner-detail">
                        <span>Waktu scan</span>
                        <strong id="scanTime"></strong>
                    </div>

                    <div class="scanner-detail">
                        <span>Status absensi</span>
                        <strong id="attendanceStatus"></strong>
                    </div>

                    <div class="scanner-detail">
                        <span>Keterlambatan</span>
                        <strong id="lateMinutes"></strong>
                    </div>

                    <div class="scanner-detail" id="reasonRow" hidden>
                        <span>Alasan izin</span>
                        <strong id="permitReason"></strong>
                    </div>

                    <div class="scanner-detail" id="deadlineRow" hidden>
                        <span>Batas kembali</span>
                        <strong id="permitDeadline"></strong>
                    </div>
                </div>
            </section>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<canvas id="canvas" hidden></canvas>
<script src="{{ asset('assets/jsQR.js') }}"></script>
<script src="{{ asset('assets/scanner.js') }}"></script>
@endpush