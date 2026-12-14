<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanExcelService
{
    public function download(
        Collection $laporan,
        string $tanggal,
        ?string $kelas
    ): BinaryFileResponse {

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Laporan Absensi');

        $spreadsheet->getProperties()
            ->setCreator('GerbangSiswa')
            ->setTitle('Laporan Absensi Siswa');

        // Format tanggal laporan
        $tanggalLaporan = Carbon::parse($tanggal)
            ->locale('id')
            ->translatedFormat('l, d F Y');

        $namaKelas = $kelas ?? 'Semua Kelas';

        // Menghitung statistik
        $totalSiswa = $laporan->count();

        $totalHadir = $laporan
            ->whereNotNull('jam_masuk')
            ->count();

        $totalTerlambat = $laporan
            ->where('status', 'Terlambat')
            ->count();

        $belumMasuk = $totalSiswa - $totalHadir;

        $totalIzin = $laporan->sum('jumlah_izin');

        // Identitas sekolah
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $sheet->mergeCells('A3:I3');
        $sheet->mergeCells('A4:I4');

        $sheet->setCellValue(
            'A1',
            'SMA NEGERI 1 SUNGAI TABUK'
        );

        $sheet->setCellValue(
            'A2',
            'LAPORAN ABSENSI SISWA'
        );

        $sheet->setCellValue(
            'A3',
            'GerbangSiswa - Sistem Absensi Digital'
        );

        $sheet->setCellValue(
            'A4',
            $tanggalLaporan . ' | Kelas: ' . $namaKelas
        );

        // Desain header
        $sheet->getStyle('A1:I3')->applyFromArray([

            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],

            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '166534'],
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],

        ]);

        $sheet->getStyle('A1')->getFont()->setSize(16);

        $sheet->getStyle('A2')->getFont()->setSize(14);

        $sheet->getStyle('A3')->getFont()->setSize(11);

        $sheet->getStyle('A4:I4')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('A4')->getFont()->setBold(true);

        $sheet->getRowDimension(1)->setRowHeight(32);
        $sheet->getRowDimension(2)->setRowHeight(26);
        $sheet->getRowDimension(3)->setRowHeight(23);
        $sheet->getRowDimension(4)->setRowHeight(24);

        // Rekap statistik
        $sheet->setCellValue('A6', 'Total Siswa');
        $sheet->setCellValue('B6', $totalSiswa);

        $sheet->setCellValue('A7', 'Hadir');
        $sheet->setCellValue('B7', $totalHadir);

        $sheet->setCellValue('A8', 'Terlambat');
        $sheet->setCellValue('B8', $totalTerlambat);

        $sheet->setCellValue('D6', 'Belum Masuk');
        $sheet->setCellValue('E6', $belumMasuk);

        $sheet->setCellValue('D7', 'Izin Keluar');
        $sheet->setCellValue('E7', $totalIzin);

        $sheet->getStyle('A6:A8')->getFont()->setBold(true);

        $sheet->getStyle('D6:D7')->getFont()->setBold(true);

        $sheet->getStyle('A6:B8')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('ECFDF5');

        $sheet->getStyle('D6:E7')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('ECFDF5');

        // Judul kolom
        $headers = [

            'No',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Jam Masuk',
            'Jam Pulang',
            'Status Masuk',
            'Terlambat (menit)',
            'Izin (kali)',

        ];

        $sheet->fromArray($headers, null, 'A10');

        $sheet->getStyle('A10:I10')->applyFromArray([

            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],

            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '21835E'],
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],

        ]);

        $sheet->getRowDimension(10)->setRowHeight(28);

        // Memasukkan data siswa
        $baris = 11;

        foreach ($laporan as $item) {

            $sheet->setCellValue(
                'A' . $baris,
                $baris - 10
            );

            $sheet->setCellValueExplicit(
                'B' . $baris,
                (string) $item->username,
                DataType::TYPE_STRING
            );

            $sheet->setCellValueExplicit(
                'C' . $baris,
                (string) $item->name,
                DataType::TYPE_STRING
            );

            $sheet->setCellValueExplicit(
                'D' . $baris,
                (string) $item->class_name,
                DataType::TYPE_STRING
            );

            $sheet->setCellValue(
                'E' . $baris,
                $item->jam_masuk
                    ? Carbon::parse($item->jam_masuk)
                        ->format('H:i:s')
                    : '-'
            );

            $sheet->setCellValue(
                'F' . $baris,
                $item->jam_pulang
                    ? Carbon::parse($item->jam_pulang)
                        ->format('H:i:s')
                    : '-'
            );

            $sheet->setCellValue(
                'G' . $baris,
                $item->status
            );

            $sheet->setCellValue(
                'H' . $baris,
                $item->terlambat ?? '-'
            );

            $sheet->setCellValue(
                'I' . $baris,
                (int) $item->jumlah_izin
            );

            // Warna berdasarkan status
            $warna = match ($item->status) {

                'Tepat waktu' => 'DCFCE7',

                'Terlambat' => 'FEE2E2',

                default => 'F1F5F9',

            };

            $sheet->getStyle('G' . $baris)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB($warna);

            $sheet->getRowDimension($baris)
                ->setRowHeight(23);

            $baris++;

        }

        $barisTerakhir = $baris - 1;

        // Garis pembatas tabel
        $sheet->getStyle(
            'A10:I' . $barisTerakhir
        )->applyFromArray([

            'borders' => [

                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'B7C9BF'],
                ],

            ],

            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],

        ]);

        // Mengatur lebar kolom
        $lebarKolom = [

            'A' => 16,
            'B' => 18,
            'C' => 32,
            'D' => 18,
            'E' => 16,
            'F' => 16,
            'G' => 20,
            'H' => 22,
            'I' => 15,

        ];

        foreach ($lebarKolom as $kolom => $lebar) {

            $sheet->getColumnDimension($kolom)
                ->setWidth($lebar);

        }

        // Filter dan pembekuan judul tabel
        $sheet->setAutoFilter('A10:I' . $barisTerakhir);

        $sheet->freezePane('A11');

        // Informasi waktu
        $footer = $baris + 1;

        $sheet->mergeCells('A' . $footer . ':I' . $footer);

        $sheet->setCellValue(
            'A' . $footer,
            'Seluruh jam menggunakan WITA. Dicetak pada '
            . now('Asia/Makassar')->format('d-m-Y H:i:s')
        );

        $sheet->getStyle('A' . $footer)
            ->getFont()
            ->setItalic(true);

        // Nama file otomatis
        $kelasFile = $kelas !== null
            ? Str::slug($kelas, '-', null)
            : 'Semua-Kelas';

        $kelasFile = $kelas !== null
            ? strtoupper($kelasFile)
            : $kelasFile;

        $namaFile = 'Laporan_Absensi_'
            . $tanggal
            . '_'
            . ($kelasFile ?: 'Kelas')
            . '.xlsx';

        // Menyimpan file sementara di luar folder public
        $folder = storage_path('app/private/exports');

        if (!is_dir($folder)) {
            \Illuminate\Support\Facades\File::ensureDirectoryExists(
                $folder,
                0700
            );
        }

        $path = $folder . DIRECTORY_SEPARATOR
            . Str::uuid() . '.xlsx';

        try {

            $writer = new Xlsx($spreadsheet);

            $writer->save($path);

        } catch (\Throwable $exception) {

            \Illuminate\Support\Facades\File::delete($path);

            throw $exception;

        } finally {

            $spreadsheet->disconnectWorksheets();

        }

        return response()
            ->download($path, $namaFile, [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'private, no-store',
            ])
            ->deleteFileAfterSend(true);
    }
}