<?php
// Penjualan 3 toko x 4 minggu
$A = [[10,12,8,15], [5,7,6,9], [20,18,22,25]];
$B = [[8,9,11,10], [6,4,7,5], [15,20,17,19]];
$C = [[80,70,90,85], [60,75,65,70], [90,85,95,80]];

// Menjumlahkan Toko A + B + C
for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $hasil[$b][$k] = $A[$b][$k] + $B[$b][$k] + $C[$b][$k];
    }
}

// Menampilkan hasil
foreach ($hasil as $baris) {
    echo implode("\t", $baris) . "\n";
}
?>
