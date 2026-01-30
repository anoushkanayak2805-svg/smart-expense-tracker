<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$expense_id = $_GET['id'];

// Ownership check before delete
$check = mysqli_query(
    $conn,
    "SELECT id FROM expenses WHERE id = $expense_id AND user_id = $user_id"
);

if (mysqli_num_rows($check) != 1) {
    die("Unauthorized delete attempt");
}

// Delete
mysqli_query(
    $conn,
    "DELETE FROM expenses WHERE id = $expense_id AND user_id = $user_id"
);

header("Location: list.php");
exit();
