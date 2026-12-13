
<?php

declare(strict_types=1);

// LAB 6 - ABSTRACTION DAN POLYMORPHISM PHP

// ==========================================
// 1. ABSTRACT CLASS FIGUR GEOMETRI
// ==========================================

abstract class FigurGeometri
{
    abstract public function hitungLuas(): float;

    abstract public function hitungKeliling(): float;

    abstract public function namaBentuk(): string;

    public function tampilkanInformasi(): string
    {
        return sprintf(
            "%s | Luas: %.2f | Keliling: %.2f",
            $this->namaBentuk(),
            $this->hitungLuas(),
            $this->hitungKeliling()
        );
    }
}


// ==========================================
// 2. CLASS CAKRAM
// ==========================================

class Cakram extends FigurGeometri
{
    public function __construct(
        private float $jari
    ) {
        if ($jari <= 0) {
            throw new InvalidArgumentException(
                "Jari-jari harus lebih besar dari nol."
            );
        }
    }

    public function hitungLuas(): float
    {
        return M_PI * $this->jari * $this->jari;
    }

    public function hitungKeliling(): float
    {
        return 2 * M_PI * $this->jari;
    }

    public function namaBentuk(): string
    {
        return "Cakram";
    }
}


// ==========================================
// 3. CLASS BUJUR SANGKAR
// ==========================================

class BujurSangkar extends FigurGeometri
{
    public function __construct(
        private float $panjangSisi
    ) {
        if ($panjangSisi <= 0) {
            throw new InvalidArgumentException(
                "Panjang sisi harus lebih besar dari nol."
            );
        }
    }

    public function hitungLuas(): float
    {
        return $this->panjangSisi ** 2;
    }

    public function hitungKeliling(): float
    {
        return 4 * $this->panjangSisi;
    }

    public function namaBentuk(): string
    {
        return "Bujur Sangkar";
    }
}


// ==========================================
// 4. CLASS BIDANG EMPAT
// ==========================================

class BidangEmpat extends FigurGeometri
{
    public function __construct(
        private float $panjang,
        private float $lebar
    ) {
        if ($panjang <= 0 || $lebar <= 0) {
            throw new InvalidArgumentException(
                "Panjang dan lebar harus lebih besar dari nol."
            );
        }
    }

    public function hitungLuas(): float
    {
        return $this->panjang * $this->lebar;
    }

    public function hitungKeliling(): float
    {
        return 2 * ($this->panjang + $this->lebar);
    }

    public function namaBentuk(): string
    {
        return "Bidang Empat";
    }
}


// ==========================================
// 5. INTERFACE SALURAN PESAN
// ==========================================

interface SaluranPesan
{
    public function kirimPesan(string $isi): string;
}


// ==========================================
// 6. CLASS SURAT ELEKTRONIK
// ==========================================

class SuratElektronik implements SaluranPesan
{
    public function kirimPesan(string $isi): string
    {
        return "Email berhasil dikirim: " . $isi;
    }
}


// ==========================================
// 7. CLASS PESAN INSTAN
// ==========================================

class PesanInstan implements SaluranPesan
{
    public function kirimPesan(string $isi): string
    {
        return "Pesan WhatsApp berhasil dikirim: " . $isi;
    }
}


// ==========================================
// 8. CLASS PESAN TEKS
// ==========================================

class PesanTeks implements SaluranPesan
{
    public function kirimPesan(string $isi): string
    {
        return "SMS berhasil dikirim: " . $isi;
    }
}


// ==========================================
// 9. FUNGSI POLYMORPHISM
// ==========================================

function distribusikanPesan(
    array $saluran,
    string $isiPesan
): array {

    $daftarHasil = [];

    foreach ($saluran as $media) {

        if (!$media instanceof SaluranPesan) {
            throw new InvalidArgumentException(
                "Objek harus menggunakan interface SaluranPesan."
            );
        }

        $daftarHasil[] = $media->kirimPesan($isiPesan);
    }

    return $daftarHasil;
}


// ==========================================
// 10. PENGUJIAN ABSTRACTION
// ==========================================

echo "========================================\n";
echo "       PERHITUNGAN FIGUR GEOMETRI\n";
echo "========================================\n";

$kumpulanBentuk = [
    new Cakram(10),
    new BujurSangkar(6),
    new BidangEmpat(12, 7)
];

foreach ($kumpulanBentuk as $nomor => $bentuk) {

    echo "\nBentuk ke-" . ($nomor + 1) . "\n";

    echo $bentuk->tampilkanInformasi() . "\n";

    echo "----------------------------------------\n";
}


// ==========================================
// 11. PENGUJIAN POLYMORPHISM
// ==========================================

echo "\n========================================\n";
echo "          PENGUJIAN SALURAN PESAN\n";
echo "========================================\n";

$mediaKomunikasi = [
    new SuratElektronik(),
    new PesanInstan(),
    new PesanTeks()
];

$isiPengumuman = "Jadwal perkuliahan telah diperbarui.";

$hasilPengiriman = distribusikanPesan(
    $mediaKomunikasi,
    $isiPengumuman
);

foreach ($hasilPengiriman as $nomor => $status) {

    echo ($nomor + 1) . ". " . $status . "\n";
}

echo "\n========================================\n";
echo "          PROGRAM SELESAI\n";
echo "========================================\n";

?>
