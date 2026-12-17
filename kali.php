<?php
// Penjualan 3 toko x 3 produk
$penjualan = [
    [10, 5, 8],
    [7, 9, 4],
    [12, 3, 6]
];

// Harga 3 produk
$harga = [
    [5000],
    [8000],
    [3000]
];

$C = [];

for ($i = 0; $i < 3; $i++) {
    $C[$i][0] = 0;

    for ($k = 0; $k < 3; $k++) {
        $C[$i][0] += $penjualan[$i][$k] * $harga[$k][0];
    }

    echo "Toko " . ($i + 1) . ": Rp " . $C[$i][0] . "\n";
}
?>
