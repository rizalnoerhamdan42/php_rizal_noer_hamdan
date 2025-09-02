<?php
// soal2.php

// ambil step dari POST atau default = 1
$step = $_POST['step'] ?? 1;

 
if ($step == 1) {
    // Tampilan awal
    echo "<form method='post'>";
    echo "Masukkan nama: <input type='text' name='nama'><br><br>";
    echo "<input type='hidden' name='step' value='2'>";
    echo "<input type='submit' value='Submit'>";
    echo "</form>";

} elseif ($step == 2) {
    // Tampilan kedua
    $nama = $_POST['nama'] ?? '';
    echo "Halo <b>$nama</b>, lanjut ke tahap 2.<br><br>";
    echo "<form method='post'>";
    echo "Masukkan umur: <input type='number' name='umur'><br><br>";
    echo "<input type='hidden' name='nama' value='$nama'>";
    echo "<input type='hidden' name='step' value='3'>";
    echo "<input type='submit' value='Submit'>";
    echo "</form>";

} elseif ($step == 3) {
    // Tampilan ketiga
    $nama = $_POST['nama'] ?? '';
    $umur = $_POST['umur'] ?? '';
    echo "Oke <b>$nama</b> (umur $umur), ini tahap 3.<br><br>";
    echo "<form method='post'>";
    echo "Masukkan hobi: <input type='text' name='hobi'><br><br>";
    echo "<input type='hidden' name='nama' value='$nama'>";
    echo "<input type='hidden' name='umur' value='$umur'>";
    echo "<input type='hidden' name='step' value='4'>";
    echo "<input type='submit' value='Submit'>";
    echo "</form>";

} elseif ($step == 4) {
    // Tampilan akhir
    $nama = $_POST['nama'] ?? '';
    $umur = $_POST['umur'] ?? '';
    $hobi = $_POST['hobi'] ?? '';
    
    echo "Nama: <b>$nama</b><br>";
    echo "Umur: <b>$umur</b><br>";
    echo "Hobi: <b>$hobi</b><br>";
    echo "<br><a href='soal2.php'>Ulangi lagi</a>";
}

?>
