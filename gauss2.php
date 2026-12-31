<?php
$A = [[2, 1], [5, 3]];
$n = 2;

// gabungkan A dengan matriks identitas: [A | I]
for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $A[$i][$n + $j] = ($i == $j) ? 1 : 0;
    }
}

for ($k = 0; $k < $n; $k++) {
    // jadikan angka diagonal menjadi 1
    $p = $A[$k][$k];
    for ($j = 0; $j < 2 * $n; $j++) { $A[$k][$j] /= $p; }
    // nolkan angka lain di kolom yang sama
    for ($i = 0; $i < $n; $i++) {
        if ($i != $k) {
            $m = $A[$i][$k];
            for ($j = 0; $j < 2 * $n; $j++) { $A[$i][$j] -= $m * $A[$k][$j]; }
        }
    }
}

// sisi kanan sekarang adalah inverse
for ($i = 0; $i < $n; $i++) {
    for ($j = $n; $j < 2 * $n; $j++) { echo round($A[$i][$j], 4) . "\t"; }
    echo "\n";
}