<?php

class Mahasiswa {
    public $nim;
    public $nama;
    public $prodi;

    function kuliah() {
        echo $this->nama . " sedang kuliah <br>";
    }

    function ujian() {
        echo $this->nama . " sedang ujian <br>";
    }

    function praktikum() {
        echo $this->nama . " sedang praktikum <br>";
    }
}

$mahasiswa1 = new Mahasiswa();
$mahasiswa1->nim = "245150219111001";
$mahasiswa1->nama = "Umar";
$mahasiswa1->prodi = "Teknik Informatika";

$mahasiswa2 = new Mahasiswa();
$mahasiswa2->nim = "245150219111002";
$mahasiswa2->nama = "Alvin";
$mahasiswa2->prodi = "Teknik Informatika";

$mahasiswa1->kuliah();
$mahasiswa1->ujian();
$mahasiswa1->praktikum();

echo "<br>";

$mahasiswa2->kuliah();
$mahasiswa2->ujian();
$mahasiswa2->praktikum();

?>