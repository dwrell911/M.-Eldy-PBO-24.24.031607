<?php

// LAB 1 - Perbandingan Pemrograman Prosedural dan OOP

// ======================================
// 1. PEMROGRAMAN PROSEDURAL
// ======================================

echo "=== DAFTAR BUKU (PROSEDURAL) ===\n";

$daftarBuku = [
    [
        'judul' => 'Bumi Manusia',
        'penulis' => 'Pramoedya Ananta Toer',
        'tahun' => 1980
    ],
    [
        'judul' => 'Pulang',
        'penulis' => 'Tere Liye',
        'tahun' => 2015
    ],
    [
        'judul' => 'Perahu Kertas',
        'penulis' => 'Dewi Lestari',
        'tahun' => 2009
    ]
];

foreach ($daftarBuku as $buku) {
    echo "Judul  : {$buku['judul']}\n";
    echo "Penulis: {$buku['penulis']}\n";
    echo "Tahun  : {$buku['tahun']}\n";
    echo "--------------------------\n";
}


// ======================================
// 2. PEMROGRAMAN BERORIENTASI OBJEK
// ======================================

echo "\n=== DAFTAR BUKU (OOP) ===\n";

class Buku
{
    public string $judul;
    public string $penulis;
    public int $tahunTerbit;

    public function __construct(
        string $judul,
        string $penulis,
        int $tahunTerbit
    ) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahunTerbit = $tahunTerbit;
    }

    public function info(): string
    {
        return "Judul: {$this->judul} | "
            . "Penulis: {$this->penulis} | "
            . "Tahun: {$this->tahunTerbit}";
    }
}

// Membuat beberapa objek buku
$koleksiBuku = [
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Pulang', 'Tere Liye', 2015),
    new Buku('Perahu Kertas', 'Dewi Lestari', 2009)
];

// Menampilkan data setiap objek
foreach ($koleksiBuku as $item) {
    echo $item->info() . "\n";
}