
<?php

// LAB 1 - PERBANDINGAN PEMROGRAMAN PROSEDURAL DAN OOP

// ======================================
// A. PEMROGRAMAN PROSEDURAL
// ======================================

echo "========================================\n";
echo "       KATALOG BUKU - PROSEDURAL\n";
echo "========================================\n\n";

$katalogBuku = [
    [
        'nama_buku' => 'Bumi Manusia',
        'pengarang' => 'Pramoedya Ananta Toer',
        'rilis' => 1980
    ],
    [
        'nama_buku' => 'Pulang',
        'pengarang' => 'Tere Liye',
        'rilis' => 2015
    ],
    [
        'nama_buku' => 'Perahu Kertas',
        'pengarang' => 'Dewi Lestari',
        'rilis' => 2009
    ]
];

// Menampilkan seluruh koleksi buku
foreach ($katalogBuku as $nomor => $data) {

    echo "Buku ke-" . ($nomor + 1) . "\n";
    echo "Nama Buku : " . $data['nama_buku'] . "\n";
    echo "Pengarang : " . $data['pengarang'] . "\n";
    echo "Tahun Rilis: " . $data['rilis'] . "\n";

    echo "----------------------------------------\n";
}


// ======================================
// B. PEMROGRAMAN BERORIENTASI OBJEK
// ======================================

echo "\n========================================\n";
echo "          KATALOG BUKU - OOP\n";
echo "========================================\n\n";

// Membuat class untuk merepresentasikan buku
class KoleksiBuku
{
    public string $namaBuku;
    public string $namaPengarang;
    public int $tahunRilis;

    // Constructor untuk mengisi data objek
    public function __construct(
        string $nama,
        string $pengarang,
        int $tahun
    ) {
        $this->namaBuku = $nama;
        $this->namaPengarang = $pengarang;
        $this->tahunRilis = $tahun;
    }

    // Method untuk menampilkan informasi buku
    public function tampilkanDetail(): void
    {
        echo "Nama Buku  : {$this->namaBuku}\n";
        echo "Pengarang  : {$this->namaPengarang}\n";
        echo "Tahun Rilis: {$this->tahunRilis}\n";
        echo "----------------------------------------\n";
    }
}

// Membentuk objek berdasarkan data katalog
$daftarObjekBuku = [];

foreach ($katalogBuku as $data) {

    $objekBuku = new KoleksiBuku(
        $data['nama_buku'],
        $data['pengarang'],
        $data['rilis']
    );

    $daftarObjekBuku[] = $objekBuku;
}

// Menampilkan informasi dari setiap objek
foreach ($daftarObjekBuku as $urutan => $buku) {

    echo "Data Objek Buku ke-" . ($urutan + 1) . "\n";
    $buku->tampilkanDetail();
}

echo "\nProgram katalog buku selesai dijalankan.\n";

?>
