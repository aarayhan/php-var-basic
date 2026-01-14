<?php

$nama = "Yahya";
$umur = 16;
$isStudent = true;
$hobi = ["Belajar", "Membaca Buku", "Coding"];
$nilai = 83.1;

echo "Haloo, nama saya $nama <br>";
echo "Umur saya $umur tahun <br>";
echo "Status pelajar: " . ($isStudent ? "masih pelajar" : "Udah lulus"); "<br>";
echo "Nilai rata rata ku itu : $nilai <br>";

echo "Dan hobi saya adalah: <br>";
foreach($hobi as $item) {

  echo "<li>" . $item . "<br> ";
}

echo "<br>";

var_dump($nama, $umur, $isStudent, $hobi, $nilai);


?>