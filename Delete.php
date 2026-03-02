<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? '';

if (empty($id)) {
    die("Invalid ID!");
}

// Check if record exists
$checkStmt = $pdo->prepare("SELECT id FROM transactions WHERE id = :id");
$checkStmt->execute([':id' => $id]);

if (!$checkStmt->fetch()) {
    die("Record not found!");
}

// Delete the record using prepared statement
$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);

// Redirect using the function
redirectPage("read.php");
?>