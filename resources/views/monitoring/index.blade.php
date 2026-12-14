<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Monitoring Orang Tua - GerbangSiswa</title>
</head>

<body>

    <main>

        <h1>GerbangSiswa</h1>

        <p>SMA Negeri 1 Sungai Tabuk</p>

        <h2>Monitoring Kehadiran Siswa</h2>

        <p>
            Pantau kehadiran, waktu masuk, waktu pulang
            dan perizinan anak Anda.
        </p>

        <!-- Pesan kesalahan -->

        @isset($error)

            <div role="alert" class="alert-error">
                {{ $error }}
            </div>

        @endisset

        @if (!isset($siswa))

            <!-- Formulir monitoring -->

            <form action="{{ route('monitoring.verify') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label for="nama">
                        Nama Lengkap Siswa
                    </label>

                    <br>

                    <input type="text"
                           id="nama"
                           name="nama"
                           placeholder="Masukkan nama lengkap siswa"
                           maxlength="80"
                           required>

                </div>

                <br>

                <div class="form-group">

                    <label for="pin">
                        PIN Keluarga
                    </label>

                    <br>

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

                <br>

                <button type="submit">
                    Pantau Kehadiran
                </button>

            </form>

            <p>
                Gunakan PIN keluarga yang diberikan
                oleh operator sekolah.
            </p>

        @else

            <!-- Hasil verifikasi -->

            <section class="student-result">

                <h3>Verifikasi Berhasil</h3>

                <p>
                    Nama Siswa:
                    <strong>{{ $siswa['nama'] }}</strong>
                </p>

                <p>
                    Kelas:
                    <strong>{{ $siswa['kelas'] }}</strong>
                </p>

                <a href="{{ route('monitoring.index') }}">
                    Kembali ke Monitoring
                </a>

            </section>

        @endif

        <hr>

        <a href="{{ route('login') }}">
            Login Operator dan Siswa
        </a>

    </main>

</body>
</html>