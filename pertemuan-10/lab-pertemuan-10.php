
<?php

// ==========================================
// LAB 10 - UML CLASS DIAGRAM DAN RELASI
// ==========================================

// 1. INTERFACE (REALISASI)
interface BisaDikelola
{
    public function jumlahSiswa(): int;
    public function daftarNama(): array;
}


// 2. ABSTRACT CLASS (GENERALISASI)
abstract class Individu
{
    protected string $nama;

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}


// 3. CLASS SISWA (INHERITANCE)
class Siswa extends Individu
{
    private string $nis;

    public function __construct(string $nis, string $nama)
    {
        parent::__construct($nama);
        $this->nis = $nis;
    }

    public function getNis(): string
    {
        return $this->nis;
    }
}


// 4. CLASS GURU (INHERITANCE)
class Guru extends Individu
{
    private string $nip;

    public function __construct(string $nip, string $nama)
    {
        parent::__construct($nama);
        $this->nip = $nip;
    }

    public function getNip(): string
    {
        return $this->nip;
    }
}


// 5. CLASS KELAS (AGREGASI DAN REALISASI)
class Kelas implements BisaDikelola
{
    private string $nama;
    private array $siswa = [];

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->siswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->siswa);
    }

    public function daftarNama(): array
    {
        $daftar = [];

        foreach ($this->siswa as $s) {
            $daftar[] = $s->getNama();
        }

        return $daftar;
    }

    public function getNamaKelas(): string
    {
        return $this->nama;
    }
}


// 6. CLASS SEKOLAH
class Sekolah
{
    private string $namaSekolah;

    public function __construct(string $namaSekolah)
    {
        $this->namaSekolah = $namaSekolah;
    }

    public function getNamaSekolah(): string
    {
        return $this->namaSekolah;
    }
}


// ==========================================
// PROGRAM UTAMA
// ==========================================

$sekolah = new Sekolah("SMK Negeri 1");

$kelas = new Kelas("X PBO");

$siswa1 = new Siswa("001", "Andi");
$siswa2 = new Siswa("002", "Budi");

$guru = new Guru("G001", "Pak Ahmad");

// Menambahkan siswa ke kelas (Agregasi)
$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

// Menampilkan hasil
echo "=== SISTEM DATA SEKOLAH ===\n";
echo "Sekolah: " . $sekolah->getNamaSekolah() . "\n";
echo "Kelas: " . $kelas->getNamaKelas() . "\n";
echo "Guru: " . $guru->getNama() . "\n";

echo "\n=== DAFTAR SISWA ===\n";

foreach ($kelas->daftarNama() as $nama) {
    echo "- " . $nama . "\n";
}

echo "\nJumlah Siswa: " . $kelas->jumlahSiswa();

