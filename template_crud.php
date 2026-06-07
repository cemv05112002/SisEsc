<?php
// Assuming require_once '../config/db_connect.php'; has been called
require_once __DIR__ . '../config/'

// --- CREATE (Insert Data) ---
$sql = "INSERT INTO test_table (column1, column2) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $value1, $value2); // "ss" means two strings
mysqli_stmt_execute($stmt);

// --- READ (Select Multiple Rows) ---
$sql = "SELECT * FROM test_table";
$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

// --- UPDATE ---
$sql = "UPDATE test_table SET column1 = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $newValue, $id); // "si" = string, integer
mysqli_stmt_execute($stmt);

// --- DELETE ---
$sql = "DELETE FROM test_table WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);