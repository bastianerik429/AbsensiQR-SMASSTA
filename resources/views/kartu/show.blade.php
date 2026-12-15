@extends('layout')

@section('title', 'Kartu siswa')

@push('styles')
<style>
    .slim.card #qrcode {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 16px auto;
        background: white;
        image-rendering: pixelated;
    }

    .slim.card [hidden] {
        display: none !important;
    }

    .slim.card .family-code summary {
        cursor: pointer;
    }

    .slim.card .family-code strong {
        display: block;
        margin-top: 8px;
        letter-spacing: 0.18em;
    }

    .slim.card .card-return {
        display: inline-block;
        margin-top: 18px;
    }
</style>
@endpush

@section('body')
<section class="slim card" id="studentCard">
    <div class="over">KARTU SISWA</div>

    <h1>{{ $siswa->name }}</h1>
    <p>NIS {{ $siswa->username }} · Kelas {{ $siswa->class_name }}</p>

    <canvas id="qrcode"
            role="img"
            aria-label="Kode QR absensi {{ $siswa->name }}"
            hidden></canvas>

    <p id="qrMessage" role="status">Membuat QR Code...</p>

    @if ($isOperator)
        <div class="family-code">
            <details>
                <summary>Lihat PIN Keluarga</summary>
                <strong>{{ $familyPin ?? 'Belum tersedia' }}</strong>
            </details>
        </div>
    @endif

    <p>Tunjukkan QR ini saat masuk dan keluar sekolah.</p>

    <button type="button" id="downloadQR" class="btn" disabled>
        Unduh QR (PNG)
    </button>

    <p>
        @if ($isOperator)
            <a class="card-return" href="{{ route('operator.dashboard') }}">
                ← Kembali ke dashboard operator
            </a>
        @else
            <a class="card-return" href="{{ route('dashboard') }}">
                ← Kembali ke dashboard siswa
            </a>
        @endif
    </p>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/qrcode.js') }}"></script>

    <!-- Generator QR Code -->

<script>
    const token = @json($siswa->qr_token);

    const canvas = document.getElementById('qrcode');
    const message = document.getElementById('qrMessage');

    try {
        const qr = qrcode(0, 'M');

        qr.addData(token);
        qr.make();

        const jumlahKotak = qr.getModuleCount();
        const ukuranKotak = 6;
        const margin = 4;

        const ukuran = (jumlahKotak + margin * 2) * ukuranKotak;

        canvas.width = ukuran;
        canvas.height = ukuran;

        const context = canvas.getContext('2d');

        context.fillStyle = '#ffffff';
        context.fillRect(0, 0, ukuran, ukuran);

        context.fillStyle = '#000000';

        for (let baris = 0; baris < jumlahKotak; baris++) {
            for (let kolom = 0; kolom < jumlahKotak; kolom++) {

                if (qr.isDark(baris, kolom)) {
                    context.fillRect(
                        (kolom + margin) * ukuranKotak,
                        (baris + margin) * ukuranKotak,
                        ukuranKotak,
                        ukuranKotak
                    );
                }
            }
        }

        canvas.hidden = false;
        message.hidden = true;

        // Mengaktifkan tombol download QR
        const downloadButton = document.getElementById('downloadQR');

        downloadButton.disabled = false;

        // Proses download gambar PNG
        downloadButton.addEventListener('click', function () {

            const link = document.createElement('a');

            const nis = @json($siswa->username);

            link.download = 'QR-GerbangSiswa-' + nis + '.png';

            link.href = canvas.toDataURL('image/png');

            document.body.appendChild(link);

            link.click();

            link.remove();

        });

    } catch (error) {
        message.textContent = 'QR Code gagal dibuat.';
        console.error(error);
    }
</script>
@endpush


@push('styles')
<style>
    /* Kontras PIN pada kartu siswa */
    main details > summary,
    main details > summary * {
        color: #14532d !important;
    }
</style>
@endpush


@push('styles')
<style>
    /* Tombol kembali pada kartu siswa */
    main a:is([href$="/operator"], [href$="/dashboard"], [href$="/siswa"]) {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 8px;
        background: #14532d;
        color: #fff !important;
        text-decoration: none;
    }
</style>
@endpush
