<?php
// Nilai: 3 mahasiswa x 4 mapel
$A = [
    [85,70,90,75],
    [60,80,65,88],
    [92,78,84,70]
];

// Transpose: 4 mapel x 3 mahasiswa
$AT = [
    [0,0,0],
    [0,0,0],
    [0,0,0],
    [0,0,0]
];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $AT[$k][$b] = $A[$b][$k];
    }
}

// Menghitung rata-rata tiap mapel
for ($k = 0; $k < 4; $k++) {
    $jumlah = 0;

    for ($b = 0; $b < 3; $b++) {
        $jumlah += $AT[$k][$b];
    }

    $rata = $jumlah / 3;

    echo "Mapel " . ($k + 1) . ": $rata\n";
}
?>