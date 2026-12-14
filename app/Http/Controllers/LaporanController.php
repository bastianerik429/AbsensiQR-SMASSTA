<?php

namespace App\Http\Controllers;

use App\Discipline;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    // Menampilkan laporan kehadiran siswa
    public function index(): View
    {
        $tanggal = now('Asia/Makassar')->toDateString();

        // Mengambil jam masuk pertama dan pulang terakhir
        $absensi = DB::table('events')
            ->whereDate('recorded_at', $tanggal)
            ->select('user_id')

            ->selectRaw("
                MIN(
                    CASE
                        WHEN direction = 'Masuk'
                        AND deadline IS NOT NULL
                        THEN recorded_at
                    END
                ) AS jam_masuk
            ")

            ->selectRaw("
                MAX(
                    CASE
                        WHEN direction = 'Keluar'
                        AND deadline IS NULL
                        THEN recorded_at
                    END
                ) AS jam_pulang
            ")

            ->groupBy('user_id');

        // Mengambil batas waktu kedatangan pertama
        $kedatangan = DB::table('events')
            ->whereDate('recorded_at', $tanggal)
            ->where('direction', 'Masuk')
            ->whereNotNull('deadline')
            ->orderBy('recorded_at')
            ->orderBy('id')
            ->get()
            ->unique('user_id')
            ->keyBy('user_id');

        // Menghitung jumlah izin keluar
        $izin = DB::table('exit_permits as p')

            ->join(
                'events as e',
                'e.id',
                '=',
                'p.departure_id'
            )

            ->whereColumn('p.user_id', 'e.user_id')

            ->whereDate('e.recorded_at', $tanggal)

            ->select('p.user_id')

            ->selectRaw('COUNT(*) AS jumlah_izin')

            ->groupBy('p.user_id');

        // Menggabungkan seluruh data siswa
        $laporan = DB::table('users as u')

            ->leftJoinSub(
                $absensi,
                'a',
                function ($join) {

                    $join->on('u.id', '=', 'a.user_id');

                }
            )

            ->leftJoinSub(
                $izin,
                'i',
                function ($join) {

                    $join->on('u.id', '=', 'i.user_id');

                }
            )

            ->where('u.role', 'siswa')

            ->select(
                'u.id',
                'u.username',
                'u.name',
                'u.class_name',
                'a.jam_masuk',
                'a.jam_pulang'
            )

            ->selectRaw(
                'COALESCE(i.jumlah_izin, 0) AS jumlah_izin'
            )

            ->orderBy('u.class_name')
            ->orderBy('u.name')
            ->get();

        // Menghitung status kedisiplinan
        $laporan = $laporan->map(
            function ($item) use ($kedatangan) {

                $item->status = 'Belum masuk';

                $item->terlambat = null;

                $item->warna = 'neutral';

                $masuk = $kedatangan->get($item->id);

                if ($masuk) {

                    $item->terlambat =
                        Discipline::lateMinutes(
                            $masuk->recorded_at,
                            $masuk->deadline
                        );

                    if ($item->terlambat > 0) {

                        $item->status = 'Terlambat';

                        $item->warna = 'late';

                    } else {

                        $item->status = 'Tepat waktu';

                        $item->warna = 'present';

                    }
                }

                return $item;
            }
        );

        // Statistik laporan kehadiran
        $totalSiswa = $laporan->count();

        $totalHadir = $laporan
            ->whereNotNull('jam_masuk')
            ->count();

        $totalTerlambat = $laporan
            ->where('status', 'Terlambat')
            ->count();

        $belumMasuk = $totalSiswa - $totalHadir;

        $totalIzin = $laporan->sum('jumlah_izin');

        return view('operator.laporan', compact(
            'laporan',
            'tanggal',
            'totalSiswa',
            'totalHadir',
            'totalTerlambat',
            'belumMasuk',
            'totalIzin'
        ));
    }
}