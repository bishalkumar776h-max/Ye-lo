<?php

$conn = new mysqli(
    "sql113.infinityfree.com",
    "if0_42314274",
    "lbjOwo4JsvMnplb",
    "if0_42314274_Bishalpaswan"
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>