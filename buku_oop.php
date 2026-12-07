<?php
// Pertemuan 1 - Versi OOP (Object-Oriented Programming)
// Nama : Valentina Febyola Kurniawaty
// NIM  : 24.24.033026

class Buku
{
    public string $judul;
    public string $penulis;
    public int $tahun;

    public function __construct(string $judul, string $penulis, int $tahun)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function info(): string
    {
        return "{$this->judul} - {$this->penulis} ({$this->tahun})";
    }
}

// Membuat 3 object Buku
$buku1 = new Buku('Laskar Pelangi', 'Andrea Hirata', 2005);
$buku2 = new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980);
$buku3 = new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009);

echo "=== Daftar Buku (Gaya OOP) ===\n";
echo $buku1->info() . "\n";
echo $buku2->info() . "\n";
echo $buku3->info() . "\n";
