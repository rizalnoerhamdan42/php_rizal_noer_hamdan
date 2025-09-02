<?php

$jml = $_GET['jml'] ?? 0;
echo "<table border=1 cellspacing=0 cellpadding=5>\n";

for ($a = $jml; $a > 0; $a--) {
    // hitung total untuk baris ini
    $total = 0;
    for ($b = $a; $b > 0; $b--) {
        $total += $b;
    }

     
    echo "<tr>";
    echo "<td colspan='$jml'><b>TOTAL: $total</b></td>";
    echo "</tr>\n";

     
    echo "<tr>";
    for ($b = $a; $b > 0; $b--) {
        echo "<td>$b</td>";
    }
    
    for ($c = $a + 1; $c <= $jml; $c++) {
        echo "<td>&nbsp;</td>";
    }
    echo "</tr>\n";
}

echo "</table>";

?>
