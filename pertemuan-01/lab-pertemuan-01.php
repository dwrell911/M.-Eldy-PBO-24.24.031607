
<?php

// LAB 1 - PERBANDINGAN PEMROGRAMAN PROSEDURAL DAN OOP

// ======================================
// A. PEMROGRAMAN PROSEDURAL
// ======================================

echo "=== KATALOG BUKU - PROSEDURAL ===\n\n";

$daftarBuku = [
    [
        'judul' => 'Bumi Manusia',
        'penulis' => 'Pramoedya Ananta Toer',
        'tahunTerbit' => 1980
    ],
    [
        'judul' => 'Pulang',
        'penulis' => 'Tere Liye',
        'tahunTerbit' => 2015
    ],
    [
        'judul' => 'Perahu Kertas',
        'penulis' => 'Dewi Lestari',
        'tahunTerbit' => 2009
    ]
];

foreach ($daftarBuku as $buku) {
    echo "Judul       : " . $buku['judul'] . "\n";
    echo "Penulis     : " . $buku['penulis'] . "\n";
    echo "Tahun Terbit: " . $buku['tahunTerbit'] . "\n";
    echo "----------------------------------\n";
}


// ======================================
// B. PEMROGRAMAN BERORIENTASI OBJEK
// ======================================

echo "\n=== KATALOG BUKU - OOP ===\n\n";

class Buku
{
    public $judul;
    public $penulis;
    public $tahunTerbit;

    // Constructor dengan 3 parameter
    public function __construct($judul, $penulis, $tahunTerbit)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahunTerbit = $tahunTerbit;
    }

    // Method untuk menampilkan informasi buku
    public function info()
    {
        return "Judul       : " . $this->judul . "\n"
             . "Penulis     : " . $this->penulis . "\n"
             . "Tahun Terbit: " . $this->tahunTerbit;
    }
}

// Membuat objek buku
$koleksiBuku = [
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Pulang', 'Tere Liye', 2015),
    new Buku('Perahu Kertas', 'Dewi Lestari', 2009)
];

// Menampilkan informasi objek
foreach ($koleksiBuku as $item) {
    echo $item->info() . "\n";
    echo "----------------------------------\n";
}

