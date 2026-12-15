
<?php

declare(strict_types=1);

// ==========================================
// LAB 4 - STATIC, CONST, DAN FITUR PHP 8
// ==========================================


// ==========================================
// 1. ENUM SEMESTER
// ==========================================

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}


// ==========================================
// 2. ENUM PREDIKAT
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
// 3. CLASS MAHASISWA
// ==========================================

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    // Constructor Property Promotion
    public function __construct(
        public readonly string $nim,
        public string $nama,
        private string $prodi,
        private float $ipk
    ) {
        self::$jumlah++;
    }

    // Menghitung jumlah objek Mahasiswa
    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "NIM: {$this->nim}\n"
            . "Nama: {$this->nama}\n"
            . "Prodi: {$this->prodi}\n"
            . "IPK: {$this->ipk}\n"
            . "Predikat: " . $this->predikat()->label();
    }

    // Menentukan predikat berdasarkan IPK
    public function predikat(): Predikat
    {
        if ($this->ipk >= 3.50) {
            return Predikat::Cumlaude;
        } elseif ($this->ipk >= 3.00) {
            return Predikat::SangatMemuaskan;
        } elseif ($this->ipk >= 2.50) {
            return Predikat::Memuaskan;
        }

        return Predikat::Cukup;
    }
}


// ==========================================
// 4. CLASS PRODUK
// ==========================================

class Produk
{
    // Constructor Property Promotion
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
// 5. MEMBUAT OBJEK MAHASISWA
// ==========================================

$mahasiswa1 = new Mahasiswa(
    "231011001",
    "Andi Pratama",
    "Pendidikan Teknologi Informasi",
    3.72
);

$mahasiswa2 = new Mahasiswa(
    "231011002",
    "Bunga Lestari",
    "Pendidikan Teknologi Informasi",
    3.28
);

$mahasiswa3 = new Mahasiswa(
    "231011003",
    "Cahya Nugraha",
    "Pendidikan Teknologi Informasi",
    2.91
);


// ==========================================
// 6. MENAMPILKAN DATA MAHASISWA
// ==========================================

echo "====================================\n";
echo "        DATA MAHASISWA\n";
echo "====================================\n\n";

echo $mahasiswa1->info() . "\n\n";
echo $mahasiswa2->info() . "\n\n";
echo $mahasiswa3->info() . "\n\n";


// ==========================================
// 7. PENGUJIAN STATIC DAN CONST
// ==========================================

echo "====================================\n";
echo "       INFORMASI AKADEMIK\n";
echo "====================================\n";

echo "Batas Maksimal SKS : "
    . Mahasiswa::BATAS_SKS . "\n";

echo "Jumlah Mahasiswa   : "
    . Mahasiswa::getJumlah() . "\n\n";


// ==========================================
// 8. PENGUJIAN ENUM SEMESTER
// ==========================================

echo "====================================\n";
echo "       INFORMASI SEMESTER\n";
echo "====================================\n";

$semesterAktif = Semester::from('ganjil');

echo "Semester Aktif : " . $semesterAktif->value . "\n\n";


// ==========================================
// 9. PENGUJIAN ENUM PREDIKAT
// ==========================================

echo "====================================\n";
echo "       INFORMASI PREDIKAT\n";
echo "====================================\n";

$hasilPredikat = $mahasiswa1->predikat();

echo "Predikat : " . $hasilPredikat->label() . "\n\n";


// ==========================================
// 10. MEMBUAT OBJEK PRODUK
// ==========================================

$produk1 = new Produk("Mouse", 75000, 10);
$produk2 = new Produk("Keyboard", 150000, 5);
$produk3 = new Produk("Monitor", 1200000, 3);


// ==========================================
// 11. MENAMPILKAN DATA PRODUK
// ==========================================

echo "====================================\n";
echo "          DATA PRODUK\n";
echo "====================================\n\n";

$daftarProduk = [$produk1, $produk2, $produk3];

foreach ($daftarProduk as $produk) {

    echo "Nama: " . $produk->getNama() . "\n";

    echo "Harga: Rp"
        . number_format($produk->getHarga(), 0, ',', '.') . "\n";

    echo "Stok: " . $produk->getStok() . "\n";

    echo "Total Nilai: Rp"
        . number_format($produk->totalNilai(), 0, ',', '.') . "\n\n";
}


// ==========================================
// 12. PENGUJIAN READONLY PROPERTY
// ==========================================

echo "====================================\n";
echo "       PENGUJIAN READONLY\n";
echo "====================================\n";

echo "NIM Mahasiswa : " . $mahasiswa1->nim . "\n";

// Pengujian perubahan NIM akan menghasilkan Error.
// Hapus tanda komentar di bawah untuk membuktikannya.

// $mahasiswa1->nim = "231011999";

echo "NIM bersifat readonly dan tidak dapat diubah.\n";


// ==========================================
// 13. PROGRAM SELESAI
// ==========================================

echo "\n====================================\n";
echo "          PROGRAM SELESAI\n";
echo "====================================\n";
