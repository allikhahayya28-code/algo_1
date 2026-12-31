<?php
$A = [[10, 2, 2], [2, -5, 4], [-1, 3, 5]];
$b = [20, 4, 20];
$n = 3;

// 1. Eliminasi: nolkan angka di bawah diagonal
for ($k = 0; $k < $n - 1; $k++) {
    for ($i = $k + 1; $i < $n; $i++) {
        $m = $A[$i][$k] / $A[$k][$k];
        for ($j = $k; $j < $n; $j++) {
            $A[$i][$j] -= $m * $A[$k][$j];
        }
        $b[$i] -= $m * $b[$k];
    }
}

// 2. Substitusi balik: hitung dari bawah ke atas
$x = [];
for ($i = $n - 1; $i >= 0; $i--) {
    $jumlah = 0;
    for ($j = $i + 1; $j < $n; $j++) {
        $jumlah += $A[$i][$j] * $x[$j];
    }
    $x[$i] = ($b[$i] - $jumlah) / $A[$i][$i];
}

for ($i = 0; $i < $n; $i++) {
    echo "x" . ($i + 1) . " = " . round($x[$i], 4) . "\n";
}