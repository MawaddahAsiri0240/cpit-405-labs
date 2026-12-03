<?php
// Student ID: 2306042
// Name: Mawaddah Asiri
// CPIT-405 Lab 11 - store the table as a PHP array with keys and return it as JSON

$students = [
    ["name" => "Mohammad", "total" => 4],
    ["name" => "Fahad",    "total" => 3.5],
];

header("Content-Type: application/json; charset=utf-8");
echo json_encode($students);
