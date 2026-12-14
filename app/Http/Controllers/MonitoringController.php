<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\MonitoringService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    // Menampilkan halaman monitoring orang tua
    public function index(): View
    {
        return view('monitoring.index');
    }

    // Memeriksa identitas siswa dan PIN keluarga
    public function verify(Request $request): Response
    {
        $validator = Validator::make(
            $request->only(['nama', 'pin']),
            [
                'nama' => [
                    'required',
                    'string',
                    'max:80',
                ],

                'pin' => [
                    'required',
                    'string',
                    'regex:/^[0-9]{6}$/D',
                ],
            ],
            [
                'nama.required' => 'Nama siswa wajib diisi.',
                'nama.string' => 'Nama siswa tidak valid.',
                'nama.max' => 'Nama siswa maksimal 80 karakter.',

                'pin.required' => 'PIN keluarga wajib diisi.',
                'pin.string' => 'PIN keluarga tidak valid.',
                'pin.regex' => 'PIN keluarga harus 6 digit angka.',
            ]
        );

        // Menampilkan pesan kesalahan tanpa menyimpan PIN
        if ($validator->fails()) {
            return response()->view('monitoring.index', [
                'error' => $validator->errors()->first(),
            ], 422)->header('Cache-Control', 'no-store');
        }

        $data = $validator->validated();

        $nama = trim($data['nama']);

        // Mencari akun siswa berdasarkan nama lengkap
        $candidates = User::query()
            ->where('role', 'siswa')
            ->whereRaw(
                'LOWER(name) = LOWER(?)',
                [$nama]
            )
            ->whereNotNull('family_pin')
            ->select('id', 'name', 'class_name', 'family_pin')
            ->limit(2)
            ->get();

        // Mencegah pemilihan siswa yang memiliki nama ganda
        $siswa = $candidates->count() === 1
            ? $candidates->first()
            : null;

        // Memeriksa PIN keluarga
        if ($siswa) {
            $valid = Hash::check(
                $data['pin'],
                $siswa->family_pin
            );
        } else {
            Hash::make($data['pin']);
            $valid = false;
        }

        if (!$valid) {
            return response()->view('monitoring.index', [
                'error' => 'Nama siswa atau PIN keluarga tidak sesuai. '
                    . 'Silakan periksa kembali atau hubungi operator.',
            ], 422)->header('Cache-Control', 'no-store');
        }

        // Mengambil informasi kehadiran setelah PIN valid
        $monitoring = app(MonitoringService::class)
            ->today($siswa->id);

        // Menampilkan identitas setelah verifikasi berhasil;
        return response()->view('monitoring.index', [
            'monitoring' => $monitoring,

            'riwayat' => app(monitoringservice::class)
                ->history($siswa->id),

            'siswa' => [
                'nama' => $siswa->name,
                'kelas' => $siswa->class_name,
            ],
        ])->header('Cache-Control', 'no-store');
    }
}