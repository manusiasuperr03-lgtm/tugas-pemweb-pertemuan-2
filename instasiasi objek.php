<?php
// Buat object (sudah diganti sesuai data kamu)
$dosen = new Dosen("Pak Usep", "123456");
$mahasiswa = new Mahasiswa("Ekamanda", "2306700026");

// Tampilkan data
echo "Data Dosen:<br>";
echo "Nama: " . $dosen->getNama() . "<br>";
echo "NIDN: " . $dosen->getNidn() . "<br><br>";

echo "Data Mahasiswa:<br>";
echo "Nama: " . $mahasiswa->getNama() . "<br>";
echo "NIM: " . $mahasiswa->getNim();
?>