
<?php

// ==========================================
// LAB 9 - EXCEPTION HANDLING
// ==========================================

// 1. CUSTOM EXCEPTION

class NilaiTidakValidException extends Exception
{
}

class SaldoTidakCukupException extends Exception
{
}


// ==========================================
// 2. CLASS SISWA
// ==========================================

class Siswa
{
    private int $nilai = 0;

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException(
                "Nilai harus berada antara 0 sampai 100."
            );
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}


// ==========================================
// 3. CLASS REKENING
// ==========================================

class Rekening
{
    private float $saldo;

    public function __construct(float $saldo)
    {
        $this->saldo = $saldo;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo tidak mencukupi."
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}


// ==========================================
// 4. PENGUJIAN PROGRAM
// ==========================================

echo "=== PENGUJIAN EXCEPTION HANDLING ===\n\n";

// Pengujian 1: Nilai valid
try {
    $siswa = new Siswa();
    $siswa->setNilai(85);

    echo "1. Nilai valid: " . $siswa->getNilai() . "\n";
} catch (NilaiTidakValidException $e) {
    echo "1. Gagal: " . $e->getMessage() . "\n";
}


// Pengujian 2: Nilai tidak valid
try {
    $siswa->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo "2. Exception nilai: " . $e->getMessage() . "\n";
}


// Pengujian 3: Nilai batas bawah
try {
    $siswa->setNilai(0);

    echo "3. Nilai batas bawah: " . $siswa->getNilai() . "\n";
} catch (NilaiTidakValidException $e) {
    echo "3. Gagal: " . $e->getMessage() . "\n";
}


// Pengujian 4: Penarikan saldo berhasil
try {
    $rekening = new Rekening(100000);

    $rekening->tarik(30000);

    echo "4. Saldo setelah penarikan: "
        . $rekening->getSaldo() . "\n";
} catch (SaldoTidakCukupException $e) {
    echo "4. Gagal: " . $e->getMessage() . "\n";
}


// Pengujian 5: Saldo tidak mencukupi
try {
    $rekening->tarik(200000);
} catch (SaldoTidakCukupException $e) {
    echo "5. Exception saldo: " . $e->getMessage() . "\n";
}
