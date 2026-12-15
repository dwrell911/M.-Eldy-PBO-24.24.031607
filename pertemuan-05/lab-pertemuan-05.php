<?php
declare(strict_types=1);

// ==========================================
// LAB 5 - INHERITANCE DAN METHOD OVERRIDING
// ==========================================


// ==========================================
// 1. PARENT CLASS PEGAWAI
// ==========================================

abstract class Pegawai
{
    protected string $nama;
    protected float $gajiPokok;

    public function __construct(
        string $nama,
        float $gajiPokok
    ) {
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    // Method yang akan di-override oleh class anak
    abstract public function hitungGaji(): float;

    // Method final tidak boleh di-override
    final public function info(): string
    {
        return "Nama Pegawai: " . $this->nama
            . "\nGaji: Rp "
            . number_format($this->hitungGaji(), 0, ',', '.');
    }
}


// ==========================================
// 2. CHILD CLASS GURU
// ==========================================

class Guru extends Pegawai
{
    private int $jamMengajar;

    public function __construct(
        string $nama,
        float $gajiPokok,
        int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
        $this->jamMengajar = $jamMengajar;
    }

    // Override method hitungGaji()
    public function hitungGaji(): float
    {
        return $this->gajiPokok
            + ($this->jamMengajar * 50000);
    }
}


// ==========================================
// 3. CHILD CLASS STAF
// ==========================================

class Staf extends Pegawai
{
    private float $tunjangan;

    public function __construct(
        string $nama,
        float $gajiPokok,
        float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
        $this->tunjangan = $tunjangan;
    }

    // Override method hitungGaji()
    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->tunjangan;
    }
}


// ==========================================
// 4. CHILD CLASS HONORER
// ==========================================

class Honorer extends Pegawai
{
    private int $jamKerja;

    public function __construct(
        string $nama,
        float $gajiPerJam,
        int $jamKerja
    ) {
        parent::__construct($nama, $gajiPerJam);
        $this->jamKerja = $jamKerja;
    }

    // Override method hitungGaji()
    public function hitungGaji(): float
    {
        return $this->gajiPokok * $this->jamKerja;
    }
}


// ==========================================
// 5. CLASS SEKOLAH (KOMPOSISI)
// ==========================================

class Sekolah
{
    private array $daftarPegawai = [];

    // Menambahkan objek pegawai ke sekolah
    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    // Menghitung total seluruh gaji pegawai
    public function totalGaji(): float
    {
        $total = 0.0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    // Menampilkan seluruh pegawai
    public function tampilkanPegawai(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . "\n";
            echo "----------------------------------\n";
        }
    }
}


// ==========================================
// 6. MEMBUAT OBJEK PEGAWAI
// ==========================================

$guru = new Guru(
    "Budi Santoso",
    4000000,
    24
);

$staf = new Staf(
    "Siti Aminah",
    3500000,
    500000
);

$honorer = new Honorer(
    "Andi Pratama",
    25000,
    80
);


// ==========================================
// 7. PENGUJIAN METHOD OVERRIDING
// ==========================================

echo "==================================\n";
echo "       DATA GAJI PEGAWAI\n";
echo "==================================\n\n";

echo $guru->info() . "\n\n";
echo $staf->info() . "\n\n";
echo $honorer->info() . "\n\n";


// ==========================================
// 8. PENGUJIAN KOMPOSISI SEKOLAH
// ==========================================

echo "==================================\n";
echo "       DATA PEGAWAI SEKOLAH\n";
echo "==================================\n";

$sekolah = new Sekolah();

$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

$sekolah->tampilkanPegawai();

echo "\nTOTAL GAJI SELURUH PEGAWAI\n";

echo "Rp "
    . number_format($sekolah->totalGaji(), 0, ',', '.')
    . "\n";


// ==========================================
// 9. PENGUJIAN FINAL METHOD
// ==========================================

// Method info() pada class Pegawai bersifat final.
// Jika dicoba di-override pada class anak,
// PHP akan menghasilkan Fatal Error.

// Contoh percobaan (sengaja dikomentari):
//
// class Guru extends Pegawai
// {
//     public function info(): string
//     {
//         return "Info Guru";
//     }
// }
//
// Error: Cannot override final method Pegawai::info()


// ==========================================
// 10. PROGRAM SELESAI
// ==========================================

echo "\n==================================\n";
echo "         PROGRAM SELESAI\n";
echo "==================================\n";
