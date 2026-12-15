<?php

require_once 'Buku.php';

// 1. Menampilkan nama perpustakaan
echo "<h2>Sistem Informasi Buku Perpustakaan</h2>";

echo "Nama Perpustakaan: ";
echo Buku::$namaPerpustakaan;

echo "<hr>";

// 2. Membuat objek buku
$buku1 = new Buku(
    "Pemrograman PHP",
    2024,
    "Andi"
);

$buku2 = new Buku(
    "Belajar OOP",
    2025,
    "Budi"
);

// 3. Menampilkan data buku pertama
echo "<h3>Data Buku 1</h3>";
echo "Judul: " . $buku1->judul . "<br>";
echo "Tahun Terbit: " . $buku1->tahunTerbit . "<br>";
echo "Penulis: " . $buku1->penulis . "<br>";

// 4. Menampilkan data buku kedua
echo "<h3>Data Buku 2</h3>";
echo "Judul: " . $buku2->judul . "<br>";
echo "Tahun Terbit: " . $buku2->tahunTerbit . "<br>";
echo "Penulis: " . $buku2->penulis . "<br>";

echo "<hr>";

// 5. Menguji static method judulValid()
echo "<h3>Pengujian Validasi Judul</h3>";

echo "Judul 'OOP PHP': ";
var_dump(Buku::judulValid("OOP PHP"));

echo "<br>";

echo "Judul kosong: ";
var_dump(Buku::judulValid(" "));

echo "<hr>";

// 6. Menghitung jumlah objek buku
echo "<h3>Jumlah Objek Buku</h3>";

echo "Jumlah Buku Dibuat: ";
echo Buku::getJumlahDibuat();

echo "<hr>";

// 7. Menguji status peminjaman masing-masing objek
echo "<h3>Pengujian Status Peminjaman</h3>";

$buku1->sedangDipinjam = true;

echo "Status Buku 1: ";
var_dump($buku1->sedangDipinjam);

echo "<br>";

echo "Status Buku 2: ";
var_dump($buku2->sedangDipinjam);

?>
