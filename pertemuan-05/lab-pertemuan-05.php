
<?php

declare(strict_types=1);

// LAB 5 - INHERITANCE, OVERRIDING, DAN COMPOSITION

// ==========================================
// 1. CLASS INDUK PERSONEL
// ==========================================

class PersonelDasar
{
    public function __construct(
        protected string $namaLengkap,
        protected int $pendapatanPokok
    ) {}

    // Method dasar yang dapat dikembangkan class turunan
    public function hitungPendapatan(): int
    {
        return $this->pendapatanPokok;
    }

    // Method final tidak dapat ditimpa oleh class anak
    final public function ringkasanPersonel(): string
    {
        return $this->namaLengkap . " | Rp" .
            number_format(
                $this->hitungPendapatan(),
                0,
                ',',
                '.'
            );
    }
}


// ==========================================
// 2. CLASS INSTRUKTUR
// ==========================================

class Instruktur extends PersonelDasar
{
    public function __construct(
        string $namaLengkap,
        int $pendapatanPokok,
        private int $jumlahJam
    ) {
        parent::__construct($namaLengkap, $pendapatanPokok);
    }

    // Override perhitungan pendapatan
    public function hitungPendapatan(): int
    {
        $uangMengajar = $this->jumlahJam * 50000;

        return parent::hitungPendapatan() + $uangMengajar;
    }
}


// ==========================================
// 3. CLASS PETUGAS ADMINISTRASI
// ==========================================

class OperatorAdministrasi extends PersonelDasar
{
    public function __construct(
        string $namaLengkap,
        int $pendapatanPokok,
        private int $insentifBulanan
    ) {
        parent::__construct($namaLengkap, $pendapatanPokok);
    }

    // Menghitung gaji beserta insentif
    public function hitungPendapatan(): int
    {
        return parent::hitungPendapatan()
            + $this->insentifBulanan;
    }
}


// ==========================================
// 4. CLASS TENAGA LEPAS
// ==========================================

class TenagaLepas extends PersonelDasar
{
    public function __construct(
        string $namaLengkap,
        private int $upahPerJam,
        private int $totalJam
    ) {
        parent::__construct($namaLengkap, 0);
    }

    // Pendapatan berdasarkan jumlah jam kerja
    public function hitungPendapatan(): int
    {
        return $this->upahPerJam * $this->totalJam;
    }
}


// ==========================================
// 5. CLASS UNIT PENDIDIKAN (COMPOSITION)
// ==========================================

class UnitPendidikan
{
    private array $anggotaUnit = [];

    // Menambahkan personel ke dalam unit
    public function daftarkanPersonel(PersonelDasar $orang): void
    {
        $this->anggotaUnit[] = $orang;
    }

    // Menampilkan seluruh personel
    public function tampilkanDataPersonel(): void
    {
        foreach ($this->anggotaUnit as $urutan => $orang) {

            echo ($urutan + 1) . ". "
                . $orang->ringkasanPersonel()
                . PHP_EOL;
        }
    }

    // Menghitung keseluruhan pengeluaran gaji
    public function hitungTotalPengeluaran(): int
    {
        $akumulasi = 0;

        foreach ($this->anggotaUnit as $orang) {
            $akumulasi += $orang->hitungPendapatan();
        }

        return $akumulasi;
    }
}


// ==========================================
// 6. PROGRAM UTAMA
// ==========================================

// Membuat objek unit pendidikan
$lembaga = new UnitPendidikan();

// Membuat objek dari setiap jenis personel
$pengajar = new Instruktur(
    "Ibu Maya",
    4200000,
    18
);

$operator = new OperatorAdministrasi(
    "Andi Saputra",
    3500000,
    600000
);

$pekerjaLepas = new TenagaLepas(
    "Rizal Pratama",
    55000,
    75
);

// Memasukkan seluruh objek ke unit pendidikan
$lembaga->daftarkanPersonel($pengajar);
$lembaga->daftarkanPersonel($operator);
$lembaga->daftarkanPersonel($pekerjaLepas);


// ==========================================
// 7. MENAMPILKAN HASIL PROGRAM
// ==========================================

echo "========================================\n";
echo "       DATA PERSONEL PENDIDIKAN\n";
echo "========================================\n";

$lembaga->tampilkanDataPersonel();

echo "----------------------------------------\n";

echo "Total Pengeluaran : Rp" .
    number_format(
        $lembaga->hitungTotalPengeluaran(),
        0,
        ',',
        '.'
    ) . PHP_EOL;

echo "========================================\n";
echo "         PROGRAM SELESAI\n";
echo "========================================\n";

?>
