<?php
include "db.php";

/* Get ID safely */
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

/* Delete student */
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>
