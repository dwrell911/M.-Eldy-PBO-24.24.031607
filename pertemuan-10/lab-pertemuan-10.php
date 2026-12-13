
<?php

declare(strict_types=1);

// LAB 10 - IMPLEMENTASI AGGREGATION DALAM OOP PHP

// ==========================================
// 1. CLASS PESERTA DIDIK
// ==========================================

class PesertaDidik
{
    public function __construct(
        private string $nomorInduk,
        private string $namaLengkap
    ) {
    }

    // Mengambil nomor induk peserta
    public function getNomorInduk(): string
    {
        return $this->nomorInduk;
    }

    // Mengambil nama peserta
    public function getNamaLengkap(): string
    {
        return $this->namaLengkap;
    }
}


// ==========================================
// 2. CLASS ROMBONGAN BELAJAR
// ==========================================

class RombonganBelajar
{
    /** @var PesertaDidik[] */
    private array $anggota = [];

    public function __construct(
        private string $namaRombel
    ) {
    }

    // Memasukkan objek peserta ke dalam rombel
    public function masukkanPeserta(PesertaDidik $peserta): void
    {
        $this->anggota[] = $peserta;
    }

    // Menghitung jumlah anggota rombel
    public function hitungAnggota(): int
    {
        return count($this->anggota);
    }

    // Mengambil seluruh nama peserta
    public function ambilDaftarNama(): array
    {
        $hasilNama = [];

        foreach ($this->anggota as $orang) {
            $hasilNama[] = $orang->getNamaLengkap();
        }

        return $hasilNama;
    }

    // Menampilkan seluruh informasi anggota
    public function cetakDaftarAnggota(): void
    {
        foreach ($this->anggota as $urutan => $orang) {

            echo ($urutan + 1) . ". ";
            echo $orang->getNomorInduk() . " | ";
            echo $orang->getNamaLengkap() . "\n";
        }
    }

    // Mengambil nama rombongan belajar
    public function getNamaRombel(): string
    {
        return $this->namaRombel;
    }
}


// ==========================================
// 3. MEMBUAT OBJEK PESERTA DIDIK
// ==========================================

$pesertaPertama = new PesertaDidik(
    "PD101",
    "Nadia Putri"
);

$pesertaKedua = new PesertaDidik(
    "PD102",
    "Rizky Pratama"
);

$pesertaKetiga = new PesertaDidik(
    "PD103",
    "Alya Safitri"
);

$pesertaKeempat = new PesertaDidik(
    "PD104",
    "Fajar Ramadhan"
);


// ==========================================
// 4. MEMBUAT OBJEK ROMBONGAN BELAJAR
// ==========================================

$rombongan = new RombonganBelajar("XI-RPL 1");


// ==========================================
// 5. MENDAFTARKAN PESERTA KE ROMBEL
// ==========================================

$rombongan->masukkanPeserta($pesertaPertama);
$rombongan->masukkanPeserta($pesertaKedua);
$rombongan->masukkanPeserta($pesertaKetiga);
$rombongan->masukkanPeserta($pesertaKeempat);


// ==========================================
// 6. MENAMPILKAN INFORMASI ROMBEL
// ==========================================

echo "========================================\n";
echo "       INFORMASI ROMBONGAN BELAJAR\n";
echo "========================================\n";

echo "Nama Rombel    : "
    . $rombongan->getNamaRombel() . "\n";

echo "Jumlah Peserta : "
    . $rombongan->hitungAnggota() . " orang\n";


// ==========================================
// 7. MENAMPILKAN DAFTAR ANGGOTA
// ==========================================

echo "\n========================================\n";
echo "           DAFTAR PESERTA DIDIK\n";
echo "========================================\n";

$rombongan->cetakDaftarAnggota();


// ==========================================
// 8. MENAMPILKAN DAFTAR NAMA
// ==========================================

echo "\n========================================\n";
echo "             REKAP NAMA\n";
echo "========================================\n";

foreach ($rombongan->ambilDaftarNama() as $nomor => $nama) {

    echo "Peserta " . ($nomor + 1) . ": " . $nama . "\n";
}


// ==========================================
// 9. PENUTUP PROGRAM
// ==========================================

echo "\n========================================\n";
echo "          PROGRAM SELESAI\n";
echo "========================================\n";

?>
