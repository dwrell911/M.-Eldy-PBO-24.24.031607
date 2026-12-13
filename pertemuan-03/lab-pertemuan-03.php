
<?php

// LAB 3 - PENERAPAN ENKAPSULASI DALAM OOP PHP

// ==========================================
// 1. FUNGSI FORMAT NOMINAL
// ==========================================

function formatNominal(int $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}


// ==========================================
// 2. CLASS AKUN SIMPANAN
// ==========================================

class AkunSimpanan
{
    // Atribut dibuat private agar tidak bisa
    // diubah secara langsung dari luar class.

    private string $kodeAkun;
    private string $namaNasabah;
    private int $saldoSaatIni;

    private array $aktivitas = [];

    // Constructor
    public function __construct(
        string $kode,
        string $nama,
        int $saldoAwal = 0
    ) {
        if ($saldoAwal < 0) {
            throw new InvalidArgumentException(
                "Saldo awal tidak boleh kurang dari nol."
            );
        }

        $this->kodeAkun = $kode;
        $this->namaNasabah = $nama;
        $this->saldoSaatIni = $saldoAwal;
    }

    // Mencatat aktivitas akun
    private function simpanAktivitas(
        string $jenis,
        int $nominal,
        string $keterangan
    ): void {
        $this->aktivitas[] = [
            'tanggal' => date('d-m-Y H:i:s'),
            'jenis' => $jenis,
            'nominal' => $nominal,
            'keterangan' => $keterangan,
            'saldo' => $this->saldoSaatIni
        ];
    }

    // Menambahkan dana ke akun
    public function isiSaldo(int $nominal): bool
    {
        if ($nominal <= 0) {
            return false;
        }

        $this->saldoSaatIni += $nominal;

        $this->simpanAktivitas(
            "Pengisian Saldo",
            $nominal,
            "Dana berhasil ditambahkan."
        );

        return true;
    }

    // Mengambil dana dari akun
    public function ambilSaldo(int $nominal): bool
    {
        if (
            $nominal <= 0 ||
            $nominal > $this->saldoSaatIni
        ) {
            return false;
        }

        $this->saldoSaatIni -= $nominal;

        $this->simpanAktivitas(
            "Penarikan Dana",
            $nominal,
            "Dana berhasil diambil."
        );

        return true;
    }

    // Mengirim dana ke akun lain
    public function kirimSaldo(
        AkunSimpanan $penerima,
        int $nominal
    ): bool {

        if (
            $penerima === $this ||
            $nominal <= 0 ||
            $nominal > $this->saldoSaatIni
        ) {
            return false;
        }

        $this->saldoSaatIni -= $nominal;
        $penerima->saldoSaatIni += $nominal;

        $this->simpanAktivitas(
            "Dana Keluar",
            $nominal,
            "Pengiriman ke " . $penerima->namaNasabah
        );

        $penerima->simpanAktivitas(
            "Dana Masuk",
            $nominal,
            "Penerimaan dari " . $this->namaNasabah
        );

        return true;
    }

    // Getter informasi akun
    public function getKodeAkun(): string
    {
        return $this->kodeAkun;
    }

    public function getNamaNasabah(): string
    {
        return $this->namaNasabah;
    }

    public function getSaldo(): int
    {
        return $this->saldoSaatIni;
    }

    public function getAktivitas(): array
    {
        return $this->aktivitas;
    }
}


// ==========================================
// 3. CLASS REKAP AKADEMIK
// ==========================================

class RekapAkademik
{
    private string $namaPeserta;
    private int $skorUjian = 0;

    public function __construct(string $nama)
    {
        $this->namaPeserta = $nama;
    }

    // Setter untuk mengubah skor
    public function setSkor(int $skor): bool
    {
        if ($skor < 0 || $skor > 100) {
            return false;
        }

        $this->skorUjian = $skor;

        return true;
    }

    // Getter untuk mengambil data
    public function getNamaPeserta(): string
    {
        return $this->namaPeserta;
    }

    public function getSkor(): int
    {
        return $this->skorUjian;
    }
}


// ==========================================
// 4. IMPLEMENTASI PROGRAM
// ==========================================

echo "==========================================\n";
echo "       SIMULASI PENGELOLAAN SIMPANAN\n";
echo "==========================================\n\n";

// Membuat dua akun
$akunUtama = new AkunSimpanan(
    "AS-001",
    "Nadia Putri",
    300000
);

$akunTujuan = new AkunSimpanan(
    "AS-002",
    "Rizky Pratama",
    150000
);

// Melakukan beberapa transaksi
$akunUtama->isiSaldo(100000);
$akunUtama->ambilSaldo(50000);
$akunUtama->kirimSaldo($akunTujuan, 75000);

// Pengujian transaksi gagal
echo "PENGUJIAN TRANSAKSI\n";

if (!$akunUtama->ambilSaldo(1000000)) {
    echo "Transaksi ditolak: saldo tidak mencukupi.\n";
}

if (!$akunUtama->isiSaldo(0)) {
    echo "Transaksi ditolak: nominal harus lebih dari nol.\n";
}

// Menampilkan informasi akun
$semuaAkun = [$akunUtama, $akunTujuan];

foreach ($semuaAkun as $akun) {

    echo "\n==========================================\n";
    echo "INFORMASI AKUN\n";
    echo "==========================================\n";

    echo "Kode Akun : " . $akun->getKodeAkun() . "\n";
    echo "Nasabah   : " . $akun->getNamaNasabah() . "\n";
    echo "Saldo     : " . formatNominal(
        $akun->getSaldo()
    ) . "\n";

    echo "\nRIWAYAT AKTIVITAS\n";

    if (count($akun->getAktivitas()) === 0) {
        echo "Belum terdapat aktivitas transaksi.\n";
    }

    foreach ($akun->getAktivitas() as $catatan) {

        echo "Tanggal   : " . $catatan['tanggal'] . "\n";
        echo "Aktivitas : " . $catatan['jenis'] . "\n";
        echo "Nominal   : " . formatNominal(
            $catatan['nominal']
        ) . "\n";
        echo "Keterangan: " . $catatan['keterangan'] . "\n";
        echo "Saldo     : " . formatNominal(
            $catatan['saldo']
        ) . "\n";

        echo "------------------------------------------\n";
    }
}


// ==========================================
// 5. PENGUJIAN ENKAPSULASI NILAI
// ==========================================

echo "\n==========================================\n";
echo "       PENGELOLAAN NILAI PESERTA\n";
echo "==========================================\n";

$hasilBelajar = new RekapAkademik("Nadia Putri");

// Memasukkan skor yang memenuhi ketentuan
if ($hasilBelajar->setSkor(88)) {
    echo "Skor berhasil disimpan.\n";
}

// Mencoba memasukkan skor di luar batas
if (!$hasilBelajar->setSkor(125)) {
    echo "Peringatan: Skor harus berada pada rentang 0-100.\n";
}

// Menampilkan data peserta
echo "\nNama Peserta : " .
    $hasilBelajar->getNamaPeserta() . "\n";

echo "Skor Ujian   : " .
    $hasilBelajar->getSkor() . "\n";

echo "\n==========================================\n";
echo "        PROGRAM BERAKHIR\n";
echo "==========================================\n";

?>
