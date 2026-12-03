<?php
// Student ID: 2306042
// Name: Mawaddah Asiri
// CPIT-405 Lab 10 - Task 1: power function (recursive and iterative)

// Recursive: base^exp = base * base^(exp - 1), stops when exp is 0
function power_recursive($base, $exp) {
    if ($exp == 0) {
        return 1;
    }
    if ($exp < 0) {
        return 1 / power_recursive($base, -$exp);
    }
    return $base * power_recursive($base, $exp - 1);
}

// Iterative: multiply base by itself exp times using a loop
function power_iterative($base, $exp) {
    $result = 1;
    for ($i = 0; $i < abs($exp); $i++) {
        $result *= $base;
    }
    return $exp < 0 ? 1 / $result : $result;
}

$tests = [[2, 10], [3, 4], [5, 0], [2, -2]];
$nl = (PHP_SAPI === 'cli') ? "\n" : "<br>\n";

foreach ($tests as [$base, $exp]) {
    echo "power_recursive($base, $exp) = " . power_recursive($base, $exp) . $nl;
    echo "power_iterative($base, $exp) = " . power_iterative($base, $exp) . $nl;
}
