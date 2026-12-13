
<?php

// LAB 7 - PENERAPAN TRAIT DALAM OOP PHP

// ==========================================
// 1. MEMBUAT TRAIT JEJAK PEMBUATAN
// ==========================================

trait JejakPembuatan
{
    protected ?string $waktuDibuat = null;

    // Mencatat waktu ketika objek dibuat
    public function catatWaktuPembuatan(): void
    {
        $this->waktuDibuat = date('d-m-Y H:i:s');
    }

    // Mengambil informasi waktu pembuatan
    public function ambilWaktuPembuatan(): ?string
    {
        return $this->waktuDibuat;
    }
}


// ==========================================
// 2. CLASS KOLEKSI BUKU
// ==========================================

class KoleksiBuku
{
    use JejakPembuatan;

    public function __construct(
        public string $judulBuku,
        public string $pengarang
    ) {
        $this->catatWaktuPembuatan();
    }

    public function tampilkanBuku(): void
    {
        echo "Judul Buku : " . $this->judulBuku . "\n";
        echo "Pengarang  : " . $this->pengarang . "\n";
        echo "Waktu Input: " . $this->ambilWaktuPembuatan() . "\n";
    }
}


// ==========================================
// 3. CLASS DATA PEMINJAM
// ==========================================

class DataPeminjam
{
    use JejakPembuatan;

    public function __construct(
        public string $namaPeminjam,
        public string $nomorAnggota
    ) {
        $this->catatWaktuPembuatan();
    }

    public function tampilkanPeminjam(): void
    {
        echo "Nama Peminjam : " . $this->namaPeminjam . "\n";
        echo "Nomor Anggota : " . $this->nomorAnggota . "\n";
        echo "Waktu Daftar  : " . $this->ambilWaktuPembuatan() . "\n";
    }
}


// ==========================================
// 4. MEMBUAT OBJEK KOLEKSI BUKU
// ==========================================

$bukuPertama = new KoleksiBuku(
    "Negeri 5 Menara",
    "Ahmad Fuadi"
);

$bukuKedua = new KoleksiBuku(
    "Sang Pemimpi",
    "Andrea Hirata"
);


// ==========================================
// 5. MEMBUAT OBJEK DATA PEMINJAM
// ==========================================

$peminjamPertama = new DataPeminjam(
    "Rania Putri",
    "ANG-101"
);

$peminjamKedua = new DataPeminjam(
    "Dimas Pratama",
    "ANG-102"
);


// ==========================================
// 6. MENAMPILKAN DATA BUKU
// ==========================================

echo "====================================\n";
echo "       INFORMASI KOLEKSI BUKU\n";
echo "====================================\n";

$bukuPertama->tampilkanBuku();

echo "------------------------------------\n";

$bukuKedua->tampilkanBuku();


// ==========================================
// 7. MENAMPILKAN DATA PEMINJAM
// ==========================================

echo "\n====================================\n";
echo "        INFORMASI PEMINJAM\n";
echo "====================================\n";

$peminjamPertama->tampilkanPeminjam();

echo "------------------------------------\n";

$peminjamKedua->tampilkanPeminjam();


// ==========================================
// 8. PENUTUP PROGRAM
// ==========================================

echo "\n====================================\n";
echo "       PROGRAM SELESAI\n";
echo "====================================\n";

?>
