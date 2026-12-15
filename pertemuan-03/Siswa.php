
<?php

// LAB 3 - CLASS SISWA
// Penerapan Setter dan Getter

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
