<?php
declare(strict_types=1);

// LAB 4 - STATIC, CONST, PHP 8
// 1. CLASS MAHASISWA
// ==========================================

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }
}

// ==========================================
// 2. CLASS PRODUK
// ==========================================

class Produk
{
    public function __construct(
        private string $nama,
        private int $harga,
        private int $stok
    ) {
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHarga(): int
    {
        return $this->harga;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}

// ==========================================
// 3. ENUM SEMESTER
// ==========================================

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

// ==========================================
// 4. ENUM PREDIKAT
// ==========================================

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;
    case Cukup;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
            self::Cukup => 'Cukup',
        };
    }
}

// ==========================================
// 5. MEMBUAT OBJEK MAHASISWA
// ==========================================

$mahasiswa1 = new Mahasiswa('231011001', 'Andi Pratama');
$mahasiswa2 = new Mahasiswa('231011002', 'Bunga Lestari');
$mahasiswa3 = new Mahasiswa('231011003', 'Cahya Nugraha');

// ==========================================
// 6. PENGUJIAN CONST DAN STATIC
// ==========================================

echo "=== INFORMASI MAHASISWA ===\n";

echo "NIM  : " . $mahasiswa1->nim . "\n";
echo "Nama : " . $mahasiswa1->nama . "\n";

echo "Batas Maksimal SKS : " . Mahasiswa::BATAS_SKS . "\n";

echo "Jumlah Mahasiswa : " . Mahasiswa::getJumlah() . "\n";

// ==========================================
// 7. PENGUJIAN ENUM SEMESTER
// ==========================================

echo "\n=== ENUM SEMESTER ===\n";

$semester = Semester::from('ganjil');

echo "Semester : " . $semester->value . "\n";

// ==========================================
// 8. PENGUJIAN ENUM PREDIKAT
// ==========================================

echo "\n=== ENUM PREDIKAT ===\n";

$predikat = Predikat::Cumlaude;

echo "Predikat : " . $predikat->label() . "\n";

// ==========================================
// 9. PENGUJIAN PRODUK
// ==========================================

echo "\n=== DATA PRODUK ===\n";

$produk = new Produk('Mouse', 75000, 10);

echo "Nama : " . $produk->getNama() . "\n";
echo "Harga : " . $produk->getHarga() . "\n";
echo "Stok : " . $produk->getStok() . "\n";
echo "Total Nilai : " . $produk->totalNilai() . "\n";

// ==========================================
// 10. PENGUJIAN READONLY
// ==========================================

echo "\n=== PENGUJIAN READONLY ===\n";

echo "NIM : " . $mahasiswa1->nim . "\n";

// Baris berikut sengaja dikomentari.
// Jika dijalankan, PHP akan menghasilkan Error.

// $mahasiswa1->nim = '231011999';

echo "NIM tidak dapat diubah karena readonly.\n";

// ==========================================
// 11. PROGRAM SELESAI
// ==========================================

echo "\nProgram selesai.\n";
