<?php
declare(strict_types=1);

// ==========================================
// LAB 6 - ABSTRACTION DAN POLYMORPHISM
// ==========================================


// ==========================================
// 1. ABSTRACT CLASS BANGUN DATAR
// ==========================================

abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;
}


// ==========================================
// 2. CLASS LINGKARAN
// ==========================================

class Lingkaran extends BangunDatar
{
    public function __construct(
        private float $r
    ) {
    }

    public function luas(): float
    {
        return pi() * $this->r * $this->r;
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}


// ==========================================
// 3. CLASS PERSEGI
// ==========================================

class Persegi extends BangunDatar
{
    public function __construct(
        private float $sisi
    ) {
    }

    public function luas(): float
    {
        return $this->sisi * $this->sisi;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}


// ==========================================
// 4. CLASS PERSEGI PANJANG
// ==========================================

class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {
    }

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}


// ==========================================
// 5. CLASS SEGITIGA
// ==========================================

class Segitiga extends BangunDatar
{
    public function __construct(
        private float $alas,
        private float $tinggi,
        private float $sisiA,
        private float $sisiB,
        private float $sisiC
    ) {
    }

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}


// ==========================================
// 6. INTERFACE NOTIFIKASI
// ==========================================

interface Notifikasi
{
    public function kirim(string $pesan): string;
}


// ==========================================
// 7. CLASS EMAIL
// ==========================================

class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email berhasil dikirim: " . $pesan;
    }
}


// ==========================================
// 8. CLASS WHATSAPP
// ==========================================

class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "WhatsApp berhasil dikirim: " . $pesan;
    }
}


// ==========================================
// 9. CLASS SMS
// ==========================================

class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "SMS berhasil dikirim: " . $pesan;
    }
}


// ==========================================
// 10. FUNGSI POLYMORPHISM
// ==========================================

function kirimSemua(
    array $notifikasi,
    string $pesan
): array {
    $hasil = [];

    foreach ($notifikasi as $media) {
        if (!$media instanceof Notifikasi) {
            throw new InvalidArgumentException(
                "Objek harus mengimplementasikan Notifikasi."
            );
        }

        $hasil[] = $media->kirim($pesan);
    }

    return $hasil;
}


// ==========================================
// 11. PENGUJIAN BANGUN DATAR
// ==========================================

echo "========================================\n";
echo "         HASIL BANGUN DATAR\n";
echo "========================================\n\n";

$lingkaran = new Lingkaran(7);
$persegi = new Persegi(5);
$persegiPanjang = new PersegiPanjang(3, 4);
$segitiga = new Segitiga(6, 4, 5, 5, 6);


// Polymorphism melalui abstract class
$daftarBangun = [
    $lingkaran,
    $persegi,
    $persegiPanjang,
    $segitiga
];

foreach ($daftarBangun as $bangun) {
    echo "Nama Bangun: " . get_class($bangun) . "\n";

    echo "Luas: "
        . number_format($bangun->luas(), 2, '.', '') . "\n";

    echo "Keliling: "
        . number_format($bangun->keliling(), 2, '.', '') . "\n";

    echo "----------------------------------------\n";
}


// ==========================================
// 12. PENGUJIAN NOTIFIKASI
// ==========================================

echo "\n========================================\n";
echo "         HASIL NOTIFIKASI\n";
echo "========================================\n\n";

$daftarNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS()
];

$pesan = "Selamat, tugas PBO Pertemuan 6 berhasil!";

$hasilPengiriman = kirimSemua(
    $daftarNotifikasi,
    $pesan
);

foreach ($hasilPengiriman as $hasil) {
    echo $hasil . "\n";
}


// ==========================================
// 13. PROGRAM SELESAI
// ==========================================

echo "\n========================================\n";
echo "          PROGRAM SELESAI\n";
echo "========================================\n";
