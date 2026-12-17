<?php
// Penjualan 3 toko x 4 produk
$penjualan = [
    [10, 12, 8, 15],
    [5, 7, 6, 9],
    [20, 18, 22, 25]
];

// Harga 4 produk
$harga = [
    [1000],
    [2000],
    [1500],
    [3000]
];

// Menghitung pendapatan
$C = [
    [0],
    [0],
    [0]
];

for ($i = 0; $i < 3; $i++) {
    $C[$i][0] = 0;

    for ($k = 0; $k < 4; $k++) {
        $C[$i][0] += $penjualan[$i][$k] * $harga[$k][0];
    }

    echo "Toko " . ($i + 1) . ": Rp " . $C[$i][0] . "\n";
}
?>
