<?php
// Fungsi determinan matriks 2x2
function determinan($M) {
    $a = $M[0][0];
    $b = $M[0][1];
    $c = $M[1][0];
    $d = $M[1][1];

    return ($a * $d) - ($b * $c);
}

// Matriks 2x2
$M = [
    [2, 1],
    [3, 4]
];

// Menghitung determinan
$D = determinan($M);

echo "Determinan = $D\n";

if ($D != 0) {
    echo "Determinan tidak nol\n";
} else {
    echo "Determinan sama dengan nol\n";
}
?>
