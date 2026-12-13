
<?php

declare(strict_types=1);

// LAB 9 - EXCEPTION HANDLING DALAM PHP

// ==========================================
// 1. CUSTOM EXCEPTION UNTUK PENILAIAN
// ==========================================

class SkorTidakSesuaiException extends Exception
{
}


// ==========================================
// 2. CUSTOM EXCEPTION UNTUK SALDO
// ==========================================

class DanaTidakMencukupiException extends Exception
{
}


// ==========================================
// 3. CLASS PENILAIAN PESERTA
// ==========================================

class PenilaianPeserta
{
    private int $skorAkhir = 0;

    // Memeriksa dan menyimpan skor peserta
    public function ubahSkor(int $skorBaru): void
    {
        if ($skorBaru < 0 || $skorBaru > 100) {
            throw new SkorTidakSesuaiException(
                "Skor harus berada dalam rentang 0 sampai 100."
            );
        }

        $this->skorAkhir = $skorBaru;
    }

    // Mengambil skor yang sudah tersimpan
    public function lihatSkor(): int
    {
        return $this->skorAkhir;
    }
}


// ==========================================
// 4. CLASS DOMPET NASABAH
// ==========================================

class DompetNasabah
{
    public function __construct(
        private int $saldoTersedia
    ) {
        if ($saldoTersedia < 0) {
            throw new InvalidArgumentException(
                "Saldo awal tidak boleh negatif."
            );
        }
    }

    // Proses pengambilan dana
    public function ambilDana(int $nominal): void
    {
        if ($nominal <= 0) {
            throw new InvalidArgumentException(
                "Nominal penarikan harus lebih dari nol."
            );
        }

        if ($nominal > $this->saldoTersedia) {
            throw new DanaTidakMencukupiException(
                "Permintaan dana melebihi saldo yang tersedia."
            );
        }

        $this->saldoTersedia -= $nominal;
    }

    // Mengambil informasi saldo
    public function lihatSaldo(): int
    {
        return $this->saldoTersedia;
    }
}


// ==========================================
// 5. FUNGSI FORMAT RUPIAH
// ==========================================

function tampilRupiah(int $nominal): string
{
    return "Rp" . number_format(
        $nominal,
        0,
        ',',
        '.'
    );
}


// ==========================================
// 6. PENGUJIAN EXCEPTION PENILAIAN
// ==========================================

echo "========================================\n";
echo "       PENGUJIAN DATA PENILAIAN\n";
echo "========================================\n";

$peserta = new PenilaianPeserta();

try {

    // Mencoba memasukkan skor di luar ketentuan
    $peserta->ubahSkor(125);

    echo "Skor peserta: " . $peserta->lihatSkor() . "\n";

} catch (SkorTidakSesuaiException $kesalahan) {

    echo "Validasi Gagal: "
        . $kesalahan->getMessage() . "\n";
}


// Memasukkan skor yang valid
try {

    $peserta->ubahSkor(88);

    echo "Skor berhasil disimpan.\n";
    echo "Skor Akhir: " . $peserta->lihatSkor() . "\n";

} catch (SkorTidakSesuaiException $kesalahan) {

    echo "Kesalahan: " . $kesalahan->getMessage() . "\n";
}


// ==========================================
// 7. PENGUJIAN EXCEPTION PENARIKAN DANA
// ==========================================

echo "\n========================================\n";
echo "       PENGUJIAN TRANSAKSI DOMPET\n";
echo "========================================\n";

$dompet = new DompetNasabah(125000);

echo "Saldo Awal: " . tampilRupiah(
    $dompet->lihatSaldo()
) . "\n";

try {

    // Mencoba mengambil dana melebihi saldo
    $dompet->ambilDana(200000);

    echo "Penarikan berhasil dilakukan.\n";

} catch (DanaTidakMencukupiException $kesalahan) {

    echo "Transaksi Ditolak: "
        . $kesalahan->getMessage() . "\n";
}


// Melakukan penarikan dengan nominal yang sesuai
try {

    $dompet->ambilDana(45000);

    echo "Penarikan Rp45.000 berhasil.\n";

} catch (DanaTidakMencukupiException $kesalahan) {

    echo "Transaksi Gagal: "
        . $kesalahan->getMessage() . "\n";

}


// ==========================================
// 8. MENAMPILKAN SALDO TERAKHIR
// ==========================================

echo "\n========================================\n";
echo "       RINGKASAN TRANSAKSI\n";
echo "========================================\n";

echo "Skor Peserta : " . $peserta->lihatSkor() . "\n";

echo "Saldo Akhir  : " . tampilRupiah(
    $dompet->lihatSaldo()
) . "\n";

echo "========================================\n";
echo "          PROGRAM SELESAI\n";
echo "========================================\n";

?>
