<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaPerKelasSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            $this->command->warn('Seeder siswa demo hanya berjalan di lingkungan local.');
            return;
        }

        $kelasSekolah = [
            'X-A', 'X-B', 'X-C',
            'XI-A', 'XI-B', 'XI-C',
            'XII-A', 'XII-B', 'XII-C',
        ];

        $namaDepan = [
            'Aditya', 'Ahmad', 'Aisyah', 'Amelia', 'Anisa', 'Arif',
            'Aulia', 'Bagas', 'Bayu', 'Citra', 'Dewi', 'Dimas',
            'Fajar', 'Farhan', 'Fitri', 'Intan', 'Iqbal', 'Laila',
            'Nabila', 'Naufal', 'Putri', 'Rafi', 'Rizki', 'Zahra',
        ];

        $namaBelakang = [
            'Akbar', 'Ananda', 'Andini', 'Anggraini', 'Ardiansyah',
            'Azzahra', 'Fadilah', 'Fauzan', 'Hidayat', 'Kurnia',
            'Kusuma', 'Lestari', 'Maulana', 'Nugraha', 'Permata',
            'Prasetya', 'Pratama', 'Rahma', 'Ramadhan', 'Saputra',
            'Sari', 'Setiawan', 'Utami', 'Wijaya',
        ];

        $ringkasan = DB::transaction(function () use ($kelasSekolah, $namaDepan, $namaBelakang) {
            $siswa = User::where('role', 'siswa');
            $namaTerpakai = array_flip(
                $siswa->pluck('name')->map(fn ($nama) => strtolower(trim($nama)))->all()
            );

            $daftarNama = [];
            foreach ($namaDepan as $depan) {
                foreach ($namaBelakang as $belakang) {
                    $nama = "$depan $belakang";
                    if (!isset($namaTerpakai[strtolower($nama)])) {
                        $daftarNama[] = $nama;
                    }
                }
            }
            shuffle($daftarNama);

            $nomor = 26004;
            $hasil = [];

            foreach ($kelasSekolah as $kelas) {
                $awal = (clone $siswa)->where('class_name', $kelas)->count();
                $target = $awal < 25 ? random_int(25, 30) : $awal;

                for ($i = $awal; $i < $target; $i++) {
                    do {
                        $nis = (string) $nomor++;
                        $email = $nis.'@smassta.test';
                    } while (User::where('username', $nis)->orWhere('email', $email)->exists());

                    $nama = array_pop($daftarNama);
                    if ($nama === null) {
                        throw new \RuntimeException('Kombinasi nama demo sudah habis.');
                    }

                    $pin = (string) random_int(100000, 999999);

                    $user = new User();
                    $user->username = $nis;
                    $user->name = $nama;
                    $user->email = $email;
                    $user->password = 'Siswa123!';
                    $user->role = 'siswa';
                    $user->class_name = $kelas;
                    $user->qr_token = 'GS-'.bin2hex(random_bytes(20));
                    $user->family_pin = Hash::make($pin);
                    $user->family_pin_encrypted = Crypt::encryptString($pin);
                    $user->save();
                }

                $akhir = (clone $siswa)->where('class_name', $kelas)->count();
                $hasil[] = [$kelas, $awal, $akhir - $awal, $akhir];
            }

            return $hasil;
        });

        $this->command->table(['Kelas', 'Sebelumnya', 'Ditambahkan', 'Total siswa'], $ringkasan);
        $this->command->info('Total sembilan kelas: '.array_sum(array_column($ringkasan, 3)).' siswa.');
    }
}