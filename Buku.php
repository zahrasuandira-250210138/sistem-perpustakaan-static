<?php

class Buku
{
    // Static property
    public static int $jumlahDibuat = 0;
    public static string $namaPerpustakaan = "Perpustakaan Kampus";

    // Property biasa (non-static)
    public string $judul;
    public int $tahunTerbit;
    public string $penulis;
    public bool $sedangDipinjam;

    // Constructor
    public function __construct(
        string $judul,
        int $tahunTerbit,
        string $penulis
    ) {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
        $this->penulis = $penulis;
        $this->sedangDipinjam = false;

        self::$jumlahDibuat++;
    }

    // Static method
    public static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }

    // Static method validasi judul
    public static function judulValid(string $judul): bool
    {
        return trim($judul) !== "";
    }
}
