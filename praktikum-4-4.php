<?php
$prodi = ["Teknik Informatika", "Teknik Komputer", "Ilmu Komputer", "Sistem Informasi", "Teknologi Informasi", "Pendidikan Teknologi Informasi"];
foreach($prodi as $listprodi) {
    echo $listprodi . "<br>";
}

$saya = ["NIM" => "245150219111001", "Jalur" => "SMPD", "Angkatan" => "2024"];
foreach($saya as $key => $value) {
    echo $key . ": " . $value . "<br>";
}

?>