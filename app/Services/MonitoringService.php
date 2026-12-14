<?php

namespace App\Services;

use App\Discipline;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MonitoringService
{
    // Mengambil informasi kehadiran siswa hari ini
    public function today(int $userId): array
    {
        $now = now('Asia/Makassar');

        $tanggal = $now->toDateString();

        // Mengambil absensi masuk pertama
        $masuk = DB::table('events')
            ->where('user_id', $userId)
            ->where('direction', 'Masuk')
            ->whereDate('recorded_at', $tanggal)
            ->whereNotNull('deadline')
            ->orderBy('recorded_at')
            ->first();

        // Mengambil absensi pulang
        $pulang = DB::table('events')
            ->where('user_id', $userId)
            ->where('direction', 'Keluar')
            ->whereDate('recorded_at', $tanggal)
            ->whereNull('deadline')
            ->orderByDesc('recorded_at')
            ->first();

        // Mengambil izin keluar yang masih aktif
        $izin = DB::table('exit_permits as p')
            ->join(
                'events as e',
                'e.id',
                '=',
                'p.departure_id'
            )
            ->where('p.user_id', $userId)
            ->where('e.user_id', $userId)
            ->whereNull('p.return_id')
            ->select(
                'p.reason',
                'e.recorded_at',
                'e.deadline'
            )
            ->orderByDesc('e.id')
            ->first();

        // Mengambil informasi kembali dari izin
        $kembali = DB::table('exit_permits as p')
            ->join(
                'events as keluar',
                'keluar.id',
                '=',
                'p.departure_id'
            )
            ->join(
                'events as masuk',
                'masuk.id',
                '=',
                'p.return_id'
            )
            ->where('p.user_id', $userId)
            ->where('keluar.user_id', $userId)
            ->where('masuk.user_id', $userId)
            ->whereDate('masuk.recorded_at', $tanggal)
            ->select(
                'masuk.recorded_at',
                'keluar.deadline'
            )
            ->orderByDesc('masuk.id')
            ->first();

        // Nilai awal informasi kehadiran
        $status = 'Belum masuk sekolah';

        $warna = 'neutral';

        $kedisiplinan = 'Belum ada data';

        $terlambat = null;

        $statusIzin = 'Tidak ada izin aktif';

        $statusKembali = null;

        // Menghitung kedisiplinan siswa
        if ($masuk) {

            $status = 'Berada di sekolah';

            $warna = 'success';

            $kedisiplinan = Discipline::attendanceStatus(
                $masuk->recorded_at,
                $masuk->deadline
            );

            $terlambat = Discipline::lateMinutes(
                $masuk->recorded_at,
                $masuk->deadline
            );
        }

        // Memeriksa informasi kembali dari izin
        if ($kembali) {

            $status = 'Kembali ke sekolah';

            $warna = 'success';

            if ($kembali->deadline) {

                $statusKembali = Discipline::permitStatus(
                    $kembali->recorded_at,
                    $kembali->deadline
                );

            }

        }

        // Memeriksa status pulang
        if ($pulang) {

            $status = 'Sudah pulang';

            $warna = 'blue';

        }

        // Memeriksa izin keluar sementara
        if ($izin) {

            $status = 'Sedang izin keluar';

            $statusIzin = 'Izin aktif';

            $warna = 'warning';

            if (
                $izin->deadline &&
                $now->gt(Carbon::parse($izin->deadline))
            ) {

                $status = 'Melewati batas izin';

                $statusIzin = 'Terlambat kembali';

                $warna = 'danger';

            }

        }

        // Mengirim hasil monitoring
        return [

            'tanggal' => $now->locale('id')
                ->translatedFormat('l, d F Y'),

            'status' => $status,

            'warna' => $warna,

            'masuk' => $masuk
                ? Carbon::parse($masuk->recorded_at)
                    ->format('H:i:s') . ' WITA'
                : 'Belum masuk',

            'pulang' => $pulang
                ? Carbon::parse($pulang->recorded_at)
                    ->format('H:i:s') . ' WITA'
                : 'Belum pulang',

            'kedisiplinan' => $kedisiplinan,

            'terlambat' => $terlambat,

            'status_izin' => $statusIzin,

            'alasan_izin' => $izin?->reason,

            'jam_izin' => $izin
                ? Carbon::parse($izin->recorded_at)
                    ->format('d-m-Y H:i:s') . ' WITA'
                : null,

            'batas_kembali' => $izin?->deadline
                ? Carbon::parse($izin->deadline)
                    ->format('d-m-Y H:i:s') . ' WITA'
                : null,

            'jam_kembali' => $kembali
                ? Carbon::parse($kembali->recorded_at)
                    ->format('H:i:s') . ' WITA'
                : null,

            'status_kembali' => $statusKembali,

        ];
    }
}