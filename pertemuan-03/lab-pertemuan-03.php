
<?php

// LAB 3 - PENERAPAN ENKAPSULASI DALAM OOP PHP

// ==========================================
// 1. FUNGSI FORMAT NOMINAL
// ==========================================

function formatNominal(float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// ==========================================
// 2. CLASS REKENING
// ==========================================

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    // Constructor
    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    // Mencatat riwayat transaksi
    private function simpanRiwayat(
        string $jenis,
        float $jumlah,
        string $keterangan
    ): void {
        $this->riwayat[] = [
            'jenis' => $jenis,
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'saldo' => $this->saldo
        ];
    }

    // Menambahkan saldo
    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;

        $this->simpanRiwayat(
            "Setoran",
            $jumlah,
            "Dana berhasil ditambahkan."
        );

        return true;
    }

    // Mengambil saldo
    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;

        $this->simpanRiwayat(
            "Penarikan",
            $jumlah,
            "Dana berhasil diambil."
        );

        return true;
    }

    // Transfer ke rekening lain
    public function transfer(
        Rekening $tujuan,
        float $jumlah
    ): bool {
        if (
            $jumlah <= 0 ||
            $jumlah > $this->saldo ||
            $tujuan === $this
        ) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->simpanRiwayat(
            "Transfer Keluar",
            $jumlah,
            "Transfer ke rekening " . $tujuan->nomor
        );

        $tujuan->simpanRiwayat(
            "Transfer Masuk",
            $jumlah,
            "Transfer dari rekening " . $this->nomor
        );

        return true;
    }

    // Getter saldo
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    // Getter riwayat transaksi
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}

// ==========================================
// 3. CLASS SISWA
// ==========================================

class Siswa
{
    private string $nama = "";
    private int $nilai = 0;

    // Setter nama dengan validasi
    public function setNama(string $nama): bool
    {
        if (trim($nama) === "") {
            return false;
        }

        $this->nama = trim($nama);

        return true;
    }

    // Getter nama
    public function getNama(): string
    {
        return $this->nama;
    }

    // Setter nilai dengan validasi 0-100
    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }

        $this->nilai = $nilai;

        return true;
    }

    // Getter nilai
    public function getNilai(): int
    {
        return $this->nilai;
    }
}

// ==========================================
// 4. IMPLEMENTASI PROGRAM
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
// 5. IMPLEMENTASI CLASS SISWA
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
// 6. CONTOH AKSES ILEGAL
// ==========================================

// Contoh 1: Mengakses saldo private secara langsung
// echo $rekening1->saldo;

// Contoh 2: Mengubah nilai private secara langsung
// $siswa->nilai = 150;

?>

