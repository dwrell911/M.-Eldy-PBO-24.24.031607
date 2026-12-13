
<?php

declare(strict_types=1);

// LAB 4 - PENERAPAN STATIC, CONST, DAN FITUR PHP 8

// ==========================================
// 1. CLASS DATA PERKULIAHAN
// ==========================================

class PesertaKuliah
{
    public const MAKSIMAL_SKS = 24;

    private static int $totalPeserta = 0;

    public function __construct(
        public readonly string $kodePeserta,
        public string $namaPeserta
    ) {
        self::$totalPeserta++;
    }

    public static function hitungPeserta(): int
    {
        return self::$totalPeserta;
    }

    public function perbaruiNama(string $namaBaru): void
    {
        $this->namaPeserta = $namaBaru;
    }
}


// ==========================================
// 2. ENUM PERIODE PERKULIAHAN
// ==========================================

enum PeriodeKuliah: string
{
    case GANJIL = 'Semester Ganjil';
    case GENAP = 'Semester Genap';
}


// ==========================================
// 3. ENUM PENCAPAIAN AKADEMIK
// ==========================================

enum PencapaianAkademik
{
    case DENGAN_PUJIAN;
    case SANGAT_MEMUASKAN;
    case MEMUASKAN;

    public function getKeterangan(): string
    {
        return match ($this) {
            self::DENGAN_PUJIAN => 'Lulus Dengan Pujian',
            self::SANGAT_MEMUASKAN => 'Sangat Memuaskan',
            self::MEMUASKAN => 'Memuaskan',
        };
    }
}


// ==========================================
// 4. MEMBUAT DATA PESERTA
// ==========================================

$pesertaA = new PesertaKuliah('PBO-041', 'Alya Putri');
$pesertaB = new PesertaKuliah('PBO-042', 'Fajar Ramadhan');
$pesertaC = new PesertaKuliah('PBO-043', 'Nadia Safitri');


// ==========================================
// 5. MENAMPILKAN DAFTAR PESERTA
// ==========================================

echo "========================================\n";
echo "       SISTEM DATA PESERTA KULIAH\n";
echo "========================================\n\n";

$seluruhPeserta = [
    $pesertaA,
    $pesertaB,
    $pesertaC
];

foreach ($seluruhPeserta as $urutan => $peserta) {

    echo "Data Peserta ke-" . ($urutan + 1) . "\n";
    echo "Kode Peserta : " . $peserta->kodePeserta . "\n";
    echo "Nama         : " . $peserta->namaPeserta . "\n";

    echo "----------------------------------------\n";
}


// ==========================================
// 6. PENGUJIAN CONST DAN STATIC
// ==========================================

echo "\nINFORMASI KONFIGURASI KELAS\n";

echo "Batas Maksimal SKS : "
    . PesertaKuliah::MAKSIMAL_SKS . "\n";

echo "Jumlah Peserta     : "
    . PesertaKuliah::hitungPeserta() . "\n";


// ==========================================
// 7. PENGUJIAN ENUM PERIODE
// ==========================================

echo "\nINFORMASI PERIODE KULIAH\n";

$periodeAktif = PeriodeKuliah::GANJIL;

echo "Periode Aktif : " . $periodeAktif->value . "\n";


// ==========================================
// 8. PENGUJIAN ENUM DAN MATCH
// ==========================================

echo "\nHASIL PENCAPAIAN AKADEMIK\n";

$hasilAkademik = PencapaianAkademik::DENGAN_PUJIAN;

echo "Predikat Peserta : "
    . $hasilAkademik->getKeterangan() . "\n";


// ==========================================
// 9. PENGUJIAN READONLY PROPERTY
// ==========================================

echo "\nPENGUJIAN READONLY\n";

$pesertaA->perbaruiNama('Alya Putri Ramadhani');

echo "Nama Terbaru : "
    . $pesertaA->namaPeserta . "\n";

echo "Kode Peserta : "
    . $pesertaA->kodePeserta . "\n";

// Contoh perubahan yang tidak diperbolehkan:
// $pesertaA->kodePeserta = 'PBO-999';

echo "\n========================================\n";
echo "          PROGRAM SELESAI\n";
echo "========================================\n";

?>
