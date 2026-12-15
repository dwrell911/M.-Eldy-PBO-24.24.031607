
<?php

// LAB 3 - IMPLEMENTASI ENKAPSULASI

require_once 'Rekening.php';
require_once 'Siswa.php';

// ==========================================
// 1. FUNGSI FORMAT NOMINAL
// ==========================================

function formatNominal(float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}


// ==========================================
// 2. IMPLEMENTASI CLASS REKENING
// ==========================================

echo "====================================\n";
echo "       SIMULASI REKENING\n";
echo "====================================\n\n";

// Membuat dua rekening
$rekening1 = new Rekening("RK-001", "Nadia Putri");
$rekening2 = new Rekening("RK-002", "Rizky Pratama");

// Melakukan setoran
$rekening1->setor(300000);

// Menguji setoran negatif
echo "Setor -5000: ";
echo $rekening1->setor(-5000) ? "Berhasil\n" : "Ditolak\n";

// Melakukan penarikan
$rekening1->tarik(50000);

// Menguji penarikan melebihi saldo
echo "Tarik 1000000: ";
echo $rekening1->tarik(1000000) ? "Berhasil\n" : "Ditolak\n";

// Melakukan transfer
echo "Transfer 75000: ";
echo $rekening1->transfer($rekening2, 75000)
    ? "Berhasil\n"
    : "Ditolak\n";

// Menampilkan saldo rekening
echo "\nSaldo Nadia: "
    . formatNominal($rekening1->getSaldo()) . "\n";

echo "Saldo Rizky: "
    . formatNominal($rekening2->getSaldo()) . "\n";

// Menampilkan riwayat transaksi
echo "\nRIWAYAT REKENING NADIA\n";

foreach ($rekening1->getRiwayat() as $transaksi) {
    echo "Jenis: " . $transaksi['jenis'] . "\n";
    echo "Jumlah: " . formatNominal($transaksi['jumlah']) . "\n";
    echo "Keterangan: " . $transaksi['keterangan'] . "\n";
    echo "Saldo: " . formatNominal($transaksi['saldo']) . "\n";
    echo "-----------------------------\n";
}


// ==========================================
// 3. IMPLEMENTASI CLASS SISWA
// ==========================================

echo "\n====================================\n";
echo "       DATA SISWA\n";
echo "====================================\n";

$siswa = new Siswa();

$siswa->setNama("Nadia Putri");
$siswa->setNilai(88);

echo "Nama Siswa: " . $siswa->getNama() . "\n";
echo "Nilai Siswa: " . $siswa->getNilai() . "\n";

// Menguji nama kosong
echo "\nUji nama kosong: ";
echo $siswa->setNama("") ? "Diterima\n" : "Ditolak\n";

// Menguji nilai di luar batas
echo "Uji nilai 150: ";
echo $siswa->setNilai(150) ? "Diterima\n" : "Ditolak\n";

echo "Nilai setelah validasi: "
    . $siswa->getNilai() . "\n";


// ==========================================
// 4. CONTOH AKSES ILEGAL
// ==========================================

// Contoh 1: Mengakses saldo private secara langsung
// echo $rekening1->saldo;

// Contoh 2: Mengubah nilai private secara langsung
// $siswa->nilai = 150;

?>
