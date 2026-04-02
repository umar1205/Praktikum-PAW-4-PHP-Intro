<?php
    function penjumlahanAngka($num1, $num2) {
        $sum = $num1 + $num2;
        return $sum;
    }

    $result1 = penjumlahanAngka(6, 2);
    $result2 = penjumlahanAngka(9, 9);

    echo "Hasil penjumlahan dari 6 + 2 adalah " . $result1;
    echo "<br>";
    echo "Hasil penjumlahan dari 9 + 9 adalah " . $result2;

    function panjangString($string1) {
        $panjang = strlen($string1);
        return $panjang;
    }

    $panjang1 = panjangString("Teknik");
    $panjang2 = panjangString("Informatika");

    echo "<br>";
    echo "Panjang dari string Teknik adalah " . $panjang1;
    echo "<br>";
    echo "Panjang dari string Informatika adalah " . $panjang2;
    echo "<br>";

?>