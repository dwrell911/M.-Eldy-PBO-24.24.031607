
<?php

// LAB 3 - CLASS REKENING
// Penerapan Enkapsulasi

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
